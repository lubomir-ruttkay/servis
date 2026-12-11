<?php

namespace App\Filament\Resources\HistoryDevicehistories\Pages;

use App\Filament\Resources\HistoryDevicehistories\HistoryDevicehistoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHistoryDevicehistory extends EditRecord
{
    protected static string $resource = HistoryDevicehistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
