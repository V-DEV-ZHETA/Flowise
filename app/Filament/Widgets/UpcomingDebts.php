<?php

namespace App\Filament\Widgets;

use App\Models\Debt;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Number;

class UpcomingDebts extends BaseWidget
{
    protected static ?string $heading = 'Hutang & Tagihan Mendatang';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Debt::query()
                    ->where('user_id', auth()->id())
                    ->where('status', 'pending')
                    ->where('due_date', '>=', now())
                    ->orderBy('due_date', 'asc')
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'debt' => 'Hutang',
                        'bill' => 'Tagihan',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR', locale: 'id'),

                Tables\Columns\TextColumn::make('due_date')
                    ->label('Jatuh Tempo')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(fn (Debt $record): string => $record->due_date->diffInDays(now()) <= 3 ? 'danger' : 'warning'),

                Tables\Columns\TextColumn::make('remaining_amount')
                    ->label('Sisa')
                    ->money('IDR', locale: 'id')
                    ->getStateUsing(fn (Debt $record): float => $record->remaining_amount),
            ])
            ->defaultSort('due_date', 'asc')
            ->heading('Hutang & Tagihan Mendatang')
            ->description('5 tagihan terdekat yang akan jatuh tempo');
    }
}
