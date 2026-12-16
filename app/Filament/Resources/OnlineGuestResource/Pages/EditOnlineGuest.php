<?php

namespace App\Filament\Resources\OnlineGuestResource\Pages;

use App\Filament\Resources\OnlineGuestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOnlineGuest extends EditRecord
{
    protected static string $resource = OnlineGuestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    // redirect
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
