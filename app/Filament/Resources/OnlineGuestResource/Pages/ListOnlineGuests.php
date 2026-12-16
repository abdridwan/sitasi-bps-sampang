<?php

namespace App\Filament\Resources\OnlineGuestResource\Pages;

use App\Filament\Resources\OnlineGuestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOnlineGuests extends ListRecords
{
    protected static string $resource = OnlineGuestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
