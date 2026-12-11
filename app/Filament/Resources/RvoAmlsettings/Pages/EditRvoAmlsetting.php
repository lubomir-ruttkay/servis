<?php

namespace App\Filament\Resources\RvoAmlsettings\Pages;

use App\Filament\Resources\RvoAmlsettings\RvoAmlsettingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRvoAmlsetting extends EditRecord
{
    protected static string $resource = RvoAmlsettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
