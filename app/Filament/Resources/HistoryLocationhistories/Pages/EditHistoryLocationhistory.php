<?php

namespace App\Filament\Resources\HistoryLocationhistories\Pages;

use App\Filament\Resources\HistoryLocationhistories\HistoryLocationhistoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHistoryLocationhistory extends EditRecord
{
    protected static string $resource = HistoryLocationhistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
