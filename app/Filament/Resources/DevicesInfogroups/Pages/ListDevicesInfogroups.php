<?php

namespace App\Filament\Resources\DevicesInfogroups\Pages;

use App\Filament\Resources\DevicesInfogroups\DevicesInfogroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDevicesInfogroups extends ListRecords
{
    protected static string $resource = DevicesInfogroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
