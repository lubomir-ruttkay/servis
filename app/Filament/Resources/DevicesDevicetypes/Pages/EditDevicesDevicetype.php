<?php

namespace App\Filament\Resources\DevicesDevicetypes\Pages;

use App\Filament\Resources\DevicesDevicetypes\DevicesDevicetypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDevicesDevicetype extends EditRecord
{
    protected static string $resource = DevicesDevicetypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
