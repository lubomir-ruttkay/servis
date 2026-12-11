<?php

namespace App\Filament\Resources\UsersGroups\Pages;

use App\Filament\Resources\UsersGroups\UsersGroupResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUsersGroup extends CreateRecord
{
    protected static string $resource = UsersGroupResource::class;
}
