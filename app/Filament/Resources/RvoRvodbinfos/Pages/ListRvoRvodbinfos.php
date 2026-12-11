<?php

namespace App\Filament\Resources\RvoRvodbinfos\Pages;

use App\Filament\Resources\RvoRvodbinfos\RvoRvodbinfoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRvoRvodbinfos extends ListRecords
{
    protected static string $resource = RvoRvodbinfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
