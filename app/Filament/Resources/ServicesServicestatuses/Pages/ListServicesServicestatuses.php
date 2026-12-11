<?php

namespace App\Filament\Resources\ServicesServicestatuses\Pages;

use App\Filament\Resources\ServicesServicestatuses\ServicesServicestatusResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServicesServicestatuses extends ListRecords
{
    protected static string $resource = ServicesServicestatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
