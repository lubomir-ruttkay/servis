<?php

namespace App\Filament\Resources\DevicesDevices\Pages;

use App\Filament\Resources\DevicesDevices\DevicesDeviceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDevicesDevices extends ListRecords
{
    protected static string $resource = DevicesDeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
