<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    protected $fillable = [
        'reference_code', 'name', 'email', 'phone', 'organization',
        'source', 'interest', 'status', 'assigned_to',
        'follow_up_date', 'message', 'internal_notes',
    ];

    protected $casts = ['follow_up_date' => 'date'];

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
