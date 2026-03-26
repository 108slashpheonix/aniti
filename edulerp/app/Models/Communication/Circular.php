<?php

namespace App\Models\Communication;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Circular extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'attachments',
        'target_audience',
        'requires_acknowledgement',
        'created_by',
    ];

    protected $casts = [
        'attachments' => 'json',
        'requires_acknowledgement' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
}
