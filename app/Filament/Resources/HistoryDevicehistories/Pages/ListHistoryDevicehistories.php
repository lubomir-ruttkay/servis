<?php

namespace App\Filament\Resources\HistoryDevicehistories\Pages;

use App\Filament\Resources\HistoryDevicehistories\HistoryDevicehistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHistoryDevicehistories extends ListRecords
{
    protected static string $resource = HistoryDevicehistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
