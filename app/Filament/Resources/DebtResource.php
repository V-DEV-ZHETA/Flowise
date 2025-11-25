<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DebtResource\Pages;
use App\Models\Debt;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Support\Carbon;

class DebtResource extends Resource
{
    protected static ?string $model = Debt::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Hutang & Tagihan';

    protected static ?string $modelLabel = 'Hutang/Tagihan';

    protected static ?string $pluralModelLabel = 'Hutang & Tagihan';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Hutang/Tagihan')
                    ->schema([
                        Select::make('type')
                            ->label('Jenis')
                            ->options([
                                'debt' => 'Hutang',
                                'bill' => 'Tagihan',
                            ])
                            ->required()
                            ->native(false),

                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Tagihan Listrik, Hutang Bank'),

                        TextInput::make('amount')
                            ->label('Jumlah')
                            ->numeric()
                            ->required()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->step(0.01),

                        TextInput::make('paid_amount')
                            ->label('Jumlah Terbayar')
                            ->numeric()
                            ->default(0)
                            ->prefix('Rp')
                            ->minValue(0)
                            ->step(0.01),

                        DatePicker::make('due_date')
                            ->label('Tanggal Jatuh Tempo')
                            ->required()
                            ->default(now()->addDays(7))
                            ->displayFormat('d/m/Y'),

                        TextInput::make('creditor')
                            ->label('Kreditor / Pemberi Hutang')
                            ->maxLength(255)
                            ->placeholder('Contoh: Bank ABC, PT XYZ'),

                        Toggle::make('is_recurring')
                            ->label('Berulang?')
                            ->default(false)
                            ->live(),

                        Select::make('recurring_period')
                            ->label('Periode Berulang')
                            ->options([
                                'weekly' => 'Mingguan',
                                'monthly' => 'Bulanan',
                                'quarterly' => 'Triwulanan',
                                'yearly' => 'Tahunan',
                            ])
                            ->visible(fn ($get) => $get('is_recurring')),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Belum Lunas',
                                'paid' => 'Lunas',
                                'overdue' => 'Terlambat',
                            ])
                            ->default('pending')
                            ->native(false),

                        DatePicker::make('paid_date')
                            ->label('Tanggal Dibayar')
                            ->displayFormat('d/m/Y')
                            ->visible(fn ($get) => $get('status') === 'paid'),

                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'debt' => 'Hutang',
                        'bill' => 'Tagihan',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match($state) {
                        'debt' => 'warning',
                        'bill' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('paid_amount')
                    ->label('Terbayar')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('remaining_amount')
                    ->label('Sisa')
                    ->money('IDR', locale: 'id')
                    ->getStateUsing(fn (Debt $record): float => $record->remaining_amount)
                    ->color(fn (Debt $record): string => $record->remaining_amount > 0 ? 'danger' : 'success'),

                TextColumn::make('due_date')
                    ->label('Jatuh Tempo')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(fn (Debt $record): string => $record->is_overdue ? 'danger' : null),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'pending' => 'Belum Lunas',
                        'paid' => 'Lunas',
                        'overdue' => 'Terlambat',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        'overdue' => 'danger',
                        default => 'gray',
                    }),

                IconColumn::make('is_recurring')
                    ->label('Berulang')
                    ->boolean()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Jenis')
                    ->options([
                        'debt' => 'Hutang',
                        'bill' => 'Tagihan',
                    ]),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Belum Lunas',
                        'paid' => 'Lunas',
                        'overdue' => 'Terlambat',
                    ]),

                Filter::make('due_date')
                    ->form([
                        DatePicker::make('due_from')
                            ->label('Dari Tanggal'),
                        DatePicker::make('due_until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['due_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('due_date', '>=', $date),
                            )
                            ->when(
                                $data['due_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('due_date', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('due_date', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDebts::route('/'),
            'create' => Pages\CreateDebt::route('/create'),
            'edit' => Pages\EditDebt::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }
}