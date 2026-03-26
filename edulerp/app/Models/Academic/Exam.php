<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'name',
        'academic_year_id',
        'start_date',
        'end_date',
    ];

    public function academicYear()
    {
        return $this->belongsTo(\App\Models\AcademicYear::class);
    }
}
