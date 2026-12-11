<?php

namespace App\Filament\Resources\LocationsTypelocations\Pages;

use App\Filament\Resources\LocationsTypelocations\LocationsTypelocationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLocationsTypelocation extends EditRecord
{
    protected static string $resource = LocationsTypelocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
