<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_default' => 'boolean'];
    }

    // 0-3 km = 5.000 | >3-5 km = 15.000 | >5 km = null (di luar jangkauan)
    public function getBiayaJemputAttribute(): ?int
    {
        $km = (float) $this->jarak_km;

        if ($km <= 3) {
            return 5000;
        }
        if ($km <= 5) {
            return 15000;
        }

        return null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}