<?php

namespace App\Filament\Resources\ServicesRepairparts\Pages;

use App\Filament\Resources\ServicesRepairparts\ServicesRepairpartResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditServicesRepairpart extends EditRecord
{
    protected static string $resource = ServicesRepairpartResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
