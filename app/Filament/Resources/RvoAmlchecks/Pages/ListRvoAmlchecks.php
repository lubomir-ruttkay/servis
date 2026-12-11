<?php

namespace App\Filament\Resources\RvoAmlchecks\Pages;

use App\Filament\Resources\RvoAmlchecks\RvoAmlcheckResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRvoAmlchecks extends ListRecords
{
    protected static string $resource = RvoAmlcheckResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
