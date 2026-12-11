<?php

namespace App\Filament\Resources\HistoryServicehistories\Pages;

use App\Filament\Resources\HistoryServicehistories\HistoryServicehistoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHistoryServicehistory extends EditRecord
{
    protected static string $resource = HistoryServicehistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
