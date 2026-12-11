<?php

namespace App\Filament\Resources\RvoRvodbinfos\Pages;

use App\Filament\Resources\RvoRvodbinfos\RvoRvodbinfoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRvoRvodbinfo extends EditRecord
{
    protected static string $resource = RvoRvodbinfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
