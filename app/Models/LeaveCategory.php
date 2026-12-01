<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveCategory extends Model
{
    protected $fillable = ['name', 'code', 'days_per_year', 'is_paid', 'requires_approval'];

    protected $casts = [
        'is_paid' => 'boolean',
        'requires_approval' => 'boolean',
    ];
}
