<?php

namespace App\Filament\Resources\LocationsRegions\Pages;

use App\Filament\Resources\LocationsRegions\LocationsRegionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLocationsRegions extends ListRecords
{
    protected static string $resource = LocationsRegionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
