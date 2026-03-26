<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Finance\FeeHead;
use App\Models\Finance\FeeStructure;
use App\Models\Finance\FeeInvoice;
use App\Models\Grade;
use App\Models\AcademicYear;
use Inertia\Inertia;

class FeeController extends Controller
{
    public function index()
    {
        return Inertia::render('Finance/Fees/Index', [
            'feeHeads' => FeeHead::all(),
            'feeStructures' => FeeStructure::with(['grade', 'feeHead'])->get(),
            'grades' => Grade::all(),
            'invoices' => FeeInvoice::with('student')->latest()->get(),
            'academicYears' => AcademicYear::where('status', 'active')->get(),
        ]);
    }

    public function storeHead(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:regular,one-time,optional',
        ]);

        FeeHead::create($validated);
        return back()->with('success', 'Fee head created.');
    }

    public function storeStructure(Request $request)
    {
        $validated = $request->validate([
            'grade_id' => 'required|exists:grades,id',
            'fee_head_id' => 'required|exists:fee_heads,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'term' => 'required',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
        ]);

        FeeStructure::create($validated);
        return back()->with('success', 'Fee structure updated for the grade.');
    }
}
