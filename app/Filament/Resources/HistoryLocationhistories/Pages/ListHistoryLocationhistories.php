<?php

namespace App\Filament\Resources\HistoryLocationhistories\Pages;

use App\Filament\Resources\HistoryLocationhistories\HistoryLocationhistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHistoryLocationhistories extends ListRecords
{
    protected static string $resource = HistoryLocationhistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
