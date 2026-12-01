<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollRule extends Model
{
    protected $fillable = [
        'name', 'code', 'type', 'calculation_type',
        'value', 'min_amount', 'max_amount', 'is_active', 'notes',
    ];

    protected $casts = [
        'value' => 'decimal:4',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
