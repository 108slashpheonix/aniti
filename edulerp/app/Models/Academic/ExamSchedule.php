<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Model;

class ExamSchedule extends Model
{
    protected $fillable = [
        'exam_id',
        'grade_id',
        'subject_id',
        'exam_date',
        'start_time',
        'end_time',
        'max_marks',
        'pass_marks',
        'room_number',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function grade()
    {
        return $this->belongsTo(\App\Models\Grade::class);
    }

    public function subject()
    {
        return $this->belongsTo(\App\Models\Subject::class);
    }
}
