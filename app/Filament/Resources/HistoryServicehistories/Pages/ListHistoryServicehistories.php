<?php

namespace App\Filament\Resources\HistoryServicehistories\Pages;

use App\Filament\Resources\HistoryServicehistories\HistoryServicehistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHistoryServicehistories extends ListRecords
{
    protected static string $resource = HistoryServicehistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
