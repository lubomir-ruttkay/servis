<?php

namespace App\Filament\Resources\DevicesDevices\Pages;

use App\Filament\Resources\DevicesDevices\DevicesDeviceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDevicesDevice extends EditRecord
{
    protected static string $resource = DevicesDeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
