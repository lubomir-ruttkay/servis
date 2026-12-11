<?php

namespace App\Filament\Resources\UsersGroups\Pages;

use App\Filament\Resources\UsersGroups\UsersGroupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUsersGroup extends EditRecord
{
    protected static string $resource = UsersGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
