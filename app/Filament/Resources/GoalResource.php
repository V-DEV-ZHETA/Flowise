<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GoalResource\Pages;
use App\Models\Goal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Number;

class GoalResource extends Resource
{
    protected static ?string $model = Goal::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Target Keuangan';

    protected static ?string $modelLabel = 'Target Keuangan';

    protected static ?string $pluralModelLabel = 'Target Keuangan';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Target')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Target')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Dana Darurat 10 Juta'),

                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),

                        TextInput::make('target_amount')
                            ->label('Target Jumlah')
                            ->numeric()
                            ->required()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->step(0.01),

                        TextInput::make('current_amount')
                            ->label('Jumlah Saat Ini')
                            ->numeric()
                            ->default(0)
                            ->prefix('Rp')
                            ->minValue(0)
                            ->step(0.01),

                        DatePicker::make('target_date')
                            ->label('Target Tanggal')
                            ->displayFormat('d/m/Y')
                            ->default(now()->addMonths(6)),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Aktif',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->default('active')
                            ->native(false),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Target')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('target_amount')
                    ->label('Target')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('current_amount')
                    ->label('Saat Ini')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('remaining_amount')
                    ->label('Sisa')
                    ->money('IDR', locale: 'id')
                    ->getStateUsing(fn (Goal $record): float => $record->remaining_amount)
                    ->color(fn (Goal $record): string => $record->remaining_amount <= 0 ? 'success' : 'warning'),

                TextColumn::make('progress')
                    ->label('Progress')
                    ->getStateUsing(fn (Goal $record): float => min($record->progress, 100))
                    ->formatStateUsing(function (float $state): \Illuminate\View\View {
                        $percentage = min(100, max(0, $state));
                        return view('filament.tables.columns.progress-bar', [
                            'percentage' => $percentage,
                            'label' => number_format($percentage, 1) . '%',
                        ]);
                    })
                    ->html(),

                TextColumn::make('target_date')
                    ->label('Target Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'active' => 'Aktif',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match($state) {
                        'active' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),

                Filter::make('target_date')
                    ->form([
                        DatePicker::make('target_from')
                            ->label('Dari Tanggal'),
                        DatePicker::make('target_until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['target_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('target_date', '>=', $date),
                            )
                            ->when(
                                $data['target_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('target_date', '<=', $date),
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
            ->defaultSort('status')
            ->defaultSort('target_date', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGoals::route('/'),
            'create' => Pages\CreateGoal::route('/create'),
            'edit' => Pages\EditGoal::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }
}