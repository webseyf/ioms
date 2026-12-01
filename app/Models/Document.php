<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = [
        'title', 'category', 'file_path', 'file_name', 'mime_type',
        'file_size', 'documentable_type', 'documentable_id',
        'access_level', 'uploaded_by', 'description',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
