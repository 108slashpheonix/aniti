<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Model;

class StudentMark extends Model
{
    protected $fillable = [
        'exam_schedule_id',
        'student_id',
        'marks_obtained',
        'attendance_status',
        'remarks',
    ];

    public function student()
    {
        return $this->belongsTo(\App\Models\Student::class);
    }

    public function schedule()
    {
        return $this->belongsTo(ExamSchedule::class, 'exam_schedule_id');
    }
}
