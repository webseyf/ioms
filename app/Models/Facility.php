<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facility extends Model
{
    protected $fillable = [
        'name', 'code', 'type', 'building_id', 'capacity',
        'hourly_rate', 'daily_rate', 'equipment', 'status',
        'description', 'image_path',
    ];

    protected $casts = [
        'equipment' => 'array',
        'hourly_rate' => 'decimal:2',
        'daily_rate' => 'decimal:2',
    ];

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(FacilityBooking::class);
    }

    public function hasConflict(string $start, string $end, ?int $ignoreBookingId = null): bool
    {
        return $this->bookings()
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($start, $end) {
                $q->where('start_datetime', '<', $end)
                  ->where('end_datetime', '>', $start);
            })
            ->exists();
    }
}
