<?php

namespace App\Filament\Resources\LocationsOperators\Pages;

use App\Filament\Resources\LocationsOperators\LocationsOperatorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLocationsOperators extends ListRecords
{
    protected static string $resource = LocationsOperatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
