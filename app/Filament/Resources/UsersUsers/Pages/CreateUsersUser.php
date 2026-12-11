<?php

namespace App\Filament\Resources\UsersUsers\Pages;

use App\Filament\Resources\UsersUsers\UsersUserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUsersUser extends CreateRecord
{
    protected static string $resource = UsersUserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['first_name'] = $data['first_name'] ?? '';
        $data['last_name'] = $data['last_name'] ?? '';
        $data['email'] = $data['email'] ?? '';
        $data['phone'] = $data['phone'] ?? '';
        $data['date_joined'] = $data['date_joined'] ?? now();

        return $data;
    }    
}
