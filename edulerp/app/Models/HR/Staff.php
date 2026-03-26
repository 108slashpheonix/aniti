<?php

namespace App\Models\HR;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'first_name',
        'last_name',
        'designation',
        'department',
        'date_of_joining',
        'date_of_birth',
        'gender',
        'phone',
        'email',
        'employment_type',
        'status',
        'user_id',
        'bank_details',
    ];

    protected $casts = [
        'bank_details' => 'array',
        'date_of_joining' => 'date',
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function leaveApplications()
    {
        return $this->hasMany(StaffLeaveApplication::class);
    }
}
