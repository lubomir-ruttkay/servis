<?php

namespace App\Filament\Resources\ServicesServices\Pages;

use App\Filament\Resources\ServicesServices\ServicesServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServicesServices extends ListRecords
{
    protected static string $resource = ServicesServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
