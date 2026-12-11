<?php

namespace App\Filament\Resources\UsersUsers\Pages;

use App\Filament\Resources\UsersUsers\UsersUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsersUsers extends ListRecords
{
    protected static string $resource = UsersUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
