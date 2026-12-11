<?php

namespace App\Filament\Resources\ServicesServices\Pages;

use App\Filament\Resources\ServicesServices\ServicesServiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditServicesService extends EditRecord
{
    protected static string $resource = ServicesServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
