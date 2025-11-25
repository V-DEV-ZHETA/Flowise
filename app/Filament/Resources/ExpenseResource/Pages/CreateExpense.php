<?php

namespace App\Filament\Resources\ExpenseResource\Pages;

use App\Filament\Resources\ExpenseResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateExpense extends CreateRecord
{
    protected static string $resource = ExpenseResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->user()?->id;
        
        // Update budget spent if category has budget
        if (isset($data['category_id']) && isset($data['date']) && auth()->user()) {
            $date = \Carbon\Carbon::parse($data['date']);
            $budget = \App\Models\Budget::where('user_id', auth()->user()->id)
                ->where('category_id', $data['category_id'])
                ->where('year', $date->year)
                ->where('month', $date->month)
                ->first();
            
            if ($budget) {
                $budget->increment('spent', $data['amount']);
            }
        }
        
        return $data;
    }
}
