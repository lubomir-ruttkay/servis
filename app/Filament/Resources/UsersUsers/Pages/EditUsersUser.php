<?php

namespace App\Filament\Resources\UsersUsers\Pages;

use App\Filament\Resources\UsersUsers\UsersUserResource;
use App\Services\PasswordSecurityService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Validation\ValidationException;

class EditUsersUser extends EditRecord
{
    protected static string $resource = UsersUserResource::class;

    protected ?string $pendingNewPassword = null;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $rawNewPassword = $data['new_password'] ?? null;
        unset($data['new_password']);

        if (is_string($rawNewPassword) && $rawNewPassword !== '') {
            $record = $this->getRecord();

            if ($record instanceof Authenticatable) {
                $targetUser = clone $record;

                if (array_key_exists('is_superuser', $data)) {
                    $targetUser->setAttribute('is_superuser', (bool) $data['is_superuser']);
                }
                if (array_key_exists('is_staff', $data)) {
                    $targetUser->setAttribute('is_staff', (bool) $data['is_staff']);
                }

                /** @var PasswordSecurityService $passwordSecurity */
                $passwordSecurity = app(PasswordSecurityService::class);
                $errors = $passwordSecurity->validateNewPassword($targetUser, $rawNewPassword);

                if (!empty($errors)) {
                    throw ValidationException::withMessages([
                        'data.new_password' => $errors,
                    ]);
                }
            }

            $this->pendingNewPassword = $rawNewPassword;
        } else {
            $this->pendingNewPassword = null;
        }

        return $data;
    }

    protected function afterSave(): void
    {
        if ($this->pendingNewPassword === null) {
            return;
        }

        $record = $this->getRecord();
        if (!$record instanceof Authenticatable) {
            return;
        }

        /** @var PasswordSecurityService $passwordSecurity */
        $passwordSecurity = app(PasswordSecurityService::class);
        $passwordSecurity->setNewPassword($record, $this->pendingNewPassword);

        $this->pendingNewPassword = null;
    }
}
