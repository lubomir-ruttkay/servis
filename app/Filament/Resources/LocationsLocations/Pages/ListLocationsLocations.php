<?php

namespace App\Filament\Resources\LocationsLocations\Pages;

use App\Filament\Resources\LocationsLocations\LocationsLocationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLocationsLocations extends ListRecords
{
    protected static string $resource = LocationsLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
