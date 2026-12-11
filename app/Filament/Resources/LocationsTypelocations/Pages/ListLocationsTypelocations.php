<?php

namespace App\Filament\Resources\LocationsTypelocations\Pages;

use App\Filament\Resources\LocationsTypelocations\LocationsTypelocationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLocationsTypelocations extends ListRecords
{
    protected static string $resource = LocationsTypelocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
