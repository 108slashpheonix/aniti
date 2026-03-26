<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AdmissionApplication extends Model
{
    use HasUuids;

    protected $fillable = [
        'application_number',
        'applicant_name',
        'date_of_birth',
        'gender',
        'grade_id',
        'academic_year_id',
        'status',
        'parent_name',
        'parent_phone',
        'parent_email',
        'documents',
        'notes',
    ];

    protected $casts = [
        'documents' => 'array',
        'date_of_birth' => 'date',
    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
