<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'code', 'type', 'max_marks', 'pass_marks'];

    public function grades()
    {
        return $this->belongsToMany(Grade::class, 'grade_subjects')
                    ->withPivot('teacher_id', 'academic_year_id');
    }
}
