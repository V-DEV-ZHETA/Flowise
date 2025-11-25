<?php

namespace App\Filament\Widgets;

use App\Models\Income;
use App\Models\Expense;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Total Pemasukan Bulan Ini
        $totalIncome = Income::where('user_id', auth()->id())
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->sum('amount');

        // Total Pengeluaran Bulan Ini
        $totalExpense = Expense::where('user_id', auth()->id())
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->sum('amount');

        // Saldo
        $balance = $totalIncome - $totalExpense;

        // Total Pemasukan All Time
        $allTimeIncome = Income::where('user_id', auth()->id())
            ->sum('amount');

        // Total Pengeluaran All Time
        $allTimeExpense = Expense::where('user_id', auth()->id())
            ->sum('amount');

        // All Time Balance
        $allTimeBalance = $allTimeIncome - $allTimeExpense;

        return [
            Stat::make('Total Pemasukan Bulan Ini', Number::currency($totalIncome, 'IDR', 'id'))
                ->description('Semua pemasukan bulan ' . now()->format('F Y'))
                ->descriptionIcon('heroicon-m-arrow-down-circle')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5]),

            Stat::make('Total Pengeluaran Bulan Ini', Number::currency($totalExpense, 'IDR', 'id'))
                ->description('Semua pengeluaran bulan ' . now()->format('F Y'))
                ->descriptionIcon('heroicon-m-arrow-up-circle')
                ->color('danger')
                ->chart([3, 5, 2, 4, 3, 6, 4]),

            Stat::make('Saldo Bulan Ini', Number::currency($balance, 'IDR', 'id'))
                ->description('Pemasukan - Pengeluaran bulan ini')
                ->descriptionIcon($balance >= 0 ? 'heroicon-m-check-circle' : 'heroicon-m-x-circle')
                ->color($balance >= 0 ? 'success' : 'danger'),

            Stat::make('Saldo Total', Number::currency($allTimeBalance, 'IDR', 'id'))
                ->description('Saldo keseluruhan')
                ->descriptionIcon($allTimeBalance >= 0 ? 'heroicon-m-banknotes' : 'heroicon-m-exclamation-triangle')
                ->color($allTimeBalance >= 0 ? 'info' : 'warning'),
        ];
    }
}
