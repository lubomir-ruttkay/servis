<?php

namespace App\Filament\Resources\UsersGroups\Pages;

use App\Filament\Resources\UsersGroups\UsersGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsersGroups extends ListRecords
{
    protected static string $resource = UsersGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
