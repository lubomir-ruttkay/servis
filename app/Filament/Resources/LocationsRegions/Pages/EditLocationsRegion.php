<?php

namespace App\Filament\Resources\LocationsRegions\Pages;

use App\Filament\Resources\LocationsRegions\LocationsRegionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLocationsRegion extends EditRecord
{
    protected static string $resource = LocationsRegionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
