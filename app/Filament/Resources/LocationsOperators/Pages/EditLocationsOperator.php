<?php

namespace App\Filament\Resources\LocationsOperators\Pages;

use App\Filament\Resources\LocationsOperators\LocationsOperatorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLocationsOperator extends EditRecord
{
    protected static string $resource = LocationsOperatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
