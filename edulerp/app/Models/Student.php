<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'admission_number',
        'roll_number',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'blood_group',
        'nationality',
        'category',
        'photo_path',
        'status',
        'current_section_id',
        'academic_year_id',
        'admission_date',
        'custom_fields',
    ];

    protected $casts = [
        'custom_fields' => 'array',
        'admission_date' => 'date',
        'date_of_birth' => 'date',
    ];

    public function parents()
    {
        return $this->hasMany(StudentParent::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'current_section_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
