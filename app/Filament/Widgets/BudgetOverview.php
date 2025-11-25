<?php

namespace App\Filament\Widgets;

use App\Models\Budget;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Number;

class BudgetOverview extends BaseWidget
{
    protected static ?string $heading = 'Ringkasan Anggaran Bulan Ini';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        return $table
            ->query(
                Budget::query()
                    ->where('user_id', auth()->id())
                    ->where('year', $currentYear)
                    ->where('month', $currentMonth)
                    ->with('category')
                    ->orderByRaw('CASE WHEN amount = 0 THEN 0 ELSE (spent / amount) * 100 END DESC')
            )
            ->columns([
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->searchable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Anggaran')
                    ->money('IDR', locale: 'id'),

                Tables\Columns\TextColumn::make('spent')
                    ->label('Terpakai')
                    ->money('IDR', locale: 'id'),

                Tables\Columns\TextColumn::make('remaining')
                    ->label('Sisa')
                    ->money('IDR', locale: 'id')
                    ->color(fn (Budget $record): string => $record->remaining < 0 ? 'danger' : 'success'),

                Tables\Columns\TextColumn::make('percentage_used')
                    ->label('Penggunaan')
                    ->getStateUsing(fn (Budget $record): float => $record->percentage_used)
                    ->formatStateUsing(function (float $state): \Illuminate\View\View {
                        $percentage = min(100, max(0, $state));
                        return view('filament.tables.columns.progress-bar', [
                            'percentage' => $percentage,
                            'label' => number_format($percentage, 1) . '%',
                        ]);
                    })
                    ->html(),
            ])
            ->heading('Ringkasan Anggaran Bulan Ini')
            ->description('Anggaran untuk bulan ' . now()->format('F Y'));
    }
}
