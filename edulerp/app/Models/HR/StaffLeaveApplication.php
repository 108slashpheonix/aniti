<?php

namespace App\Models\HR;

use Illuminate\Database\Eloquent\Model;

class StaffLeaveApplication extends Model
{
    protected $fillable = [
        'staff_id',
        'leave_type_id',
        'from_date',
        'to_date',
        'number_of_days',
        'reason',
        'status',
        'approved_by',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }
}
