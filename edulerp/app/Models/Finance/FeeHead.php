<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Model;

class FeeHead extends Model
{
    protected $fillable = [
        'name',
        'type',
        'is_active',
    ];
}
