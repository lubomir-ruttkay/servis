<?php

namespace App\Filament\Resources\DevicesDevicetypes\Pages;

use App\Filament\Resources\DevicesDevicetypes\DevicesDevicetypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDevicesDevicetypes extends ListRecords
{
    protected static string $resource = DevicesDevicetypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
