<?php

namespace App\Filament\Pages;

use App\Models\QueueRating;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Pages\Page;

class RatingPage extends Page
{
    use HasPageShield;
    // icon
    protected static ?string $navigationIcon = 'heroicon-o-star';

    // title nav
    protected static ?string $navigationLabel = 'Rating Petugas';

    // title
    protected static ?string $title = 'Rating Petugas';

    // slug
    protected static ?string $slug = 'rating-petugas';

    // sort
    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.rating-page';

    protected function getViewData(): array
    {
        $ratings = QueueRating::query()
            ->with([
                'pstOfficer:id,name,foto',
                'guestBook:id,name,instansi,keperluan'
            ])
            ->latest()
            ->paginate(9);

        return [
            'ratings' => $ratings
        ];
    }
}
