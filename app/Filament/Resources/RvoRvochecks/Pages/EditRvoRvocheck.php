<?php

namespace App\Filament\Resources\RvoRvochecks\Pages;

use App\Filament\Resources\RvoRvochecks\RvoRvocheckResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRvoRvocheck extends EditRecord
{
    protected static string $resource = RvoRvocheckResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
