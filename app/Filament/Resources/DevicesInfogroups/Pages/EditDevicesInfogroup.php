<?php

namespace App\Filament\Resources\DevicesInfogroups\Pages;

use App\Filament\Resources\DevicesInfogroups\DevicesInfogroupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDevicesInfogroup extends EditRecord
{
    protected static string $resource = DevicesInfogroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
