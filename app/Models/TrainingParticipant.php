<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingParticipant extends Model
{
    protected $fillable = [
        'training_program_id', 'employee_id', 'guest_id',
        'participant_name', 'participant_email', 'participant_phone',
        'organization', 'attendance_status', 'certificate_issued',
    ];

    protected $casts = ['certificate_issued' => 'boolean'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class, 'training_program_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
