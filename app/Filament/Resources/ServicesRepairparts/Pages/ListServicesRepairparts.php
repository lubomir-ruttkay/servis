<?php

namespace App\Filament\Resources\ServicesRepairparts\Pages;

use App\Filament\Resources\ServicesRepairparts\ServicesRepairpartResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServicesRepairparts extends ListRecords
{
    protected static string $resource = ServicesRepairpartResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
