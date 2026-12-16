<?php

namespace App\Filament\Resources\OnlineGuestResource\Pages;

use App\Filament\Resources\OnlineGuestResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateOnlineGuest extends CreateRecord
{
    protected static string $resource = OnlineGuestResource::class;

    // redirect
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
