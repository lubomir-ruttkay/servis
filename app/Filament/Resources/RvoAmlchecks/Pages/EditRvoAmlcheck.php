<?php

namespace App\Filament\Resources\RvoAmlchecks\Pages;

use App\Filament\Resources\RvoAmlchecks\RvoAmlcheckResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRvoAmlcheck extends EditRecord
{
    protected static string $resource = RvoAmlcheckResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
