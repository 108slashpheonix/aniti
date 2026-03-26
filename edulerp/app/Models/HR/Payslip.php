<?php

namespace App\Models\HR;

use Illuminate\Database\Eloquent\Model;

class Payslip extends Model
{
    protected $fillable = [
        'staff_id',
        'gross_salary',
        'total_deductions',
        'net_salary',
        'earnings_breakdown',
        'deductions_breakdown',
        'days_worked',
        'payment_status',
    ];

    protected $casts = [
        'earnings_breakdown' => 'array',
        'deductions_breakdown' => 'array',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
