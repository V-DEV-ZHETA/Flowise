<?php

namespace App\Filament\Resources\DebtResource\Pages;

use App\Filament\Resources\DebtResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDebt extends CreateRecord
{
    protected static string $resource = DebtResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        
        // Auto update status based on due date
        if (isset($data['due_date']) && \Carbon\Carbon::parse($data['due_date'])->isPast() && $data['status'] === 'pending') {
            $data['status'] = 'overdue';
        }
        
        return $data;
    }
}
