<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'expense_type_id',
        'reference_number',
        'amount',
        'expense_date',
        'description',
        'paid_by',
    ];

    public function type()
    {
        return $this->belongsTo(ExpenseType::class, 'expense_type_id');
    }
}
class ExpenseType extends Model
{
    protected $fillable = ['name'];
}
