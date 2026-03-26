<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\HR\Staff;
use App\Models\HR\Payslip;
use Inertia\Inertia;

class PayrollController extends Controller
{
    public function index()
    {
        return Inertia::render('HR/Payroll/Index', [
            'payslips' => Payslip::with('staff')->latest()->get(),
            'staffs' => Staff::where('status', 'active')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'month' => 'required', // Format YYYY-MM
            'gross_salary' => 'required|numeric',
        ]);

        $deductions = $request->input('deductions', 0);
        
        Payslip::create([
            'staff_id' => $validated['staff_id'],
            'gross_salary' => $validated['gross_salary'],
            'total_deductions' => $deductions,
            'net_salary' => $validated['gross_salary'] - $deductions,
            'earnings_breakdown' => ['Basic' => $validated['gross_salary']],
            'deductions_breakdown' => ['Taxes' => $deductions],
            'days_worked' => 30, // Placeholder
            'payment_status' => 'paid',
        ]);

        return back()->with('success', 'Payslip generated successfully.');
    }
}
