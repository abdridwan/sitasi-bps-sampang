<?php

namespace App\Filament\Resources\PstOfficerResource\Pages;

use App\Filament\Resources\PstOfficerResource;
use App\Models\PstOfficer;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;

class EditPstOfficer extends EditRecord
{
    protected static string $resource = PstOfficerResource::class;

    // sinkron data
    protected function afterSave(): void
    {
        /** @var PstOfficer $officer */
        $petugas = $this->record;

        $email = $this->data['email'] ?? null;

        if ($petugas->user) {
            $userData = [
                'name' => $petugas->name,
                'email' => $this->data['email'] ?? $petugas->user->email,
            ];

            if (filled($this->data['password'] ?? null)) {
                $userData['password'] = Hash::make($this->data['password']);
            }

            $petugas->user->update($userData);

            return;
        }

        // Jika petugas lama belum punya akun user dan email diisi saat edit
        if (filled($email)) {
            $rawPassword = filled($this->data['password'] ?? null)
                ? $this->data['password']
                : 'password123';

            $user = User::create([
                'name' => $petugas->name,
                'email' => $email,
                'password' => Hash::make($rawPassword),
            ]);

            $user->assignRole('Petugas');
            $petugas->updateQuietly(['user_id' => $user->id]);
        }
    }

    // redirect
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
