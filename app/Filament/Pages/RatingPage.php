<?php

namespace App\Filament\Pages;

use App\Models\QueueRating;
use Filament\Pages\Page;

class RatingPage extends Page
{
    // icon
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    // title nav
    protected static ?string $navigationLabel = 'Rating Petugas';

    // title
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
