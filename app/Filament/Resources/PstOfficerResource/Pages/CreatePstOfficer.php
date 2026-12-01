<?php

namespace App\Filament\Resources\PstOfficerResource\Pages;

use App\Filament\Resources\PstOfficerResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreatePstOfficer extends CreateRecord
{
    // resource
    protected static string $resource = PstOfficerResource::class;

    // title
    protected static ?string $title = 'Tambah Petugas';

    // mutasi form data
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // get email and password from form
        $email = $data['email'] ?? $this->data['email'] ?? null;
        $rawPassword = filled($this->data['password'] ?? null) ? $this->data['password'] : 'password123';

        // create user
        $createdUserId = DB::transaction(function () use ($data, $email, $rawPassword): int {
            $user = User::create([
                'name' => $data['name'],
                'email' => $email,
                'password' => Hash::make($rawPassword),
            ]);

            $user->assignRole('petugas');

            return $user->id;
        });

        $data['user_id'] = $createdUserId;
        unset($data['email'], $data['password']);

        return $data;
    }

    // redirect
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
