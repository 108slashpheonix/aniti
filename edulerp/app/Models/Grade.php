<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['name', 'order_sequence'];

    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    public function gradeSubjects()
    {
        return $this->hasMany(GradeSubject::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'grade_subjects')
                    ->withPivot('teacher_id', 'academic_year_id');
    }
}
