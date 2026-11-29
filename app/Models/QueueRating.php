<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable('guest_book_id', 'pst_officer_id', 'rating', 'keperluan', 'comment')]
class QueueRating extends Model
{
    protected function casts() : array
    {
        return [
            'rating' => 'integer',
        ];
    }

    public function guestBook(): BelongsTo
    {
        return $this->belongsTo(GuestBook::class, 'guest_book_id');
    }

    public function pstOfficer() : BelongsTo
    {
        return $this->belongsTo(PstOfficer::class);
    }
}
