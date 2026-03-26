<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    protected $fillable = [
        'grade_id',
        'fee_head_id',
        'academic_year_id',
        'term',
        'amount',
        'due_date',
        'late_fine_per_day',
    ];

    public function grade()
    {
        return $this->belongsTo(\App\Models\Grade::class);
    }

    public function feeHead()
    {
        return $this->belongsTo(FeeHead::class);
    }
}
