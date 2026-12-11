<?php

namespace App\Filament\Resources\UsersUsers\Pages;

use App\Filament\Resources\UsersUsers\UsersUserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUsersUser extends EditRecord
{
    protected static string $resource = UsersUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
