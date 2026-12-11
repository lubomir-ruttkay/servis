<?php

namespace App\Filament\Resources\RvoAmlsettings\Pages;

use App\Filament\Resources\RvoAmlsettings\RvoAmlsettingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRvoAmlsettings extends ListRecords
{
    protected static string $resource = RvoAmlsettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
