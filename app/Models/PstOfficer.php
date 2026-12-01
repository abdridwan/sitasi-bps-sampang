<?php

namespace App\Models;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

#[Fillable(['no_urut', 'name', 'nip','user_id', 'work_team_id', 'nomor_hp', 'jenis', 'foto', 'rating'])]
class PstOfficer extends Model
{
    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (!$model->no_urut) {
                $model->no_urut = static::max('no_urut') + 1;
            }
        });

        static::deleting(function (PstOfficer $officer): void {
            DB::transaction(function () use ($officer): void {
                if (method_exists($officer, 'isForceDeleting') && ! $officer->isForceDeleting()) {
                    return;
                }

                if ($officer->user && $officer->user_id !== Filament::auth()->id()) {
                    $officer->user->delete();
                }
            });
        });
    }

    public function workTeam(): BelongsTo
    {
        return $this->belongsTo(WorkTeam::class);
    }

    public function queueRatings(): HasMany
    {
        return $this->hasMany(QueueRating::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return Storage::url($this->foto);
        }

        return null;
    }
}
