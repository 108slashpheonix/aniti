<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Circular extends Model
{
    protected $fillable = [
        'title',
        'content',
        'attachments',
        'target_audience',
        'requires_acknowledgement',
        'created_by'
    ];

    protected $casts = [
        'attachments' => 'array',
        'requires_acknowledgement' => 'boolean'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
