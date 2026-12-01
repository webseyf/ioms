<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilityBooking extends Model
{
    protected $fillable = [
        'facility_id', 'booking_reference', 'title', 'purpose',
        'organizer_name', 'organizer_user_id', 'start_datetime', 'end_datetime',
        'participants_count', 'setup_type', 'equipment_needed', 'agenda',
        'is_recurring', 'recurrence_pattern', 'status', 'approved_by',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'equipment_needed' => 'array',
        'is_recurring' => 'boolean',
    ];

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_user_id');
    }
}
