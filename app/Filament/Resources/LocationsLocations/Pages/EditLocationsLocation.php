<?php

namespace App\Filament\Resources\LocationsLocations\Pages;

use App\Filament\Resources\LocationsLocations\LocationsLocationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLocationsLocation extends EditRecord
{
    protected static string $resource = LocationsLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
