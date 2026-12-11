<?php

namespace App\Filament\Resources\RvoRvochecks\Pages;

use App\Filament\Resources\RvoRvochecks\RvoRvocheckResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRvoRvochecks extends ListRecords
{
    protected static string $resource = RvoRvocheckResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
