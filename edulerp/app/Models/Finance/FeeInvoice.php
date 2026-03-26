<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class FeeInvoice extends Model
{
    use HasUuids;

    protected $fillable = [
        'invoice_number',
        'student_id',
        'academic_year_id',
        'total_amount',
        'paid_amount',
        'discount_amount',
        'fine_amount',
        'balance_amount',
        'status',
        'due_date',
    ];

    public function student()
    {
        return $this->belongsTo(\App\Models\Student::class);
    }

    public function payments()
    {
        return $this->hasMany(FeePayment::class, 'invoice_id');
    }
}
