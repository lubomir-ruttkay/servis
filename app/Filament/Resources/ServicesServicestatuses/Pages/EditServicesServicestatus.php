<?php

namespace App\Filament\Resources\ServicesServicestatuses\Pages;

use App\Filament\Resources\ServicesServicestatuses\ServicesServicestatusResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditServicesServicestatus extends EditRecord
{
    protected static string $resource = ServicesServicestatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
