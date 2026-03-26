<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Finance\Expense;
use App\Models\Finance\ExpenseType;
use Inertia\Inertia;

class ExpenseController extends Controller
{
    public function index()
    {
        return Inertia::render('Finance/Expenses/Index', [
            'expenses' => Expense::with('type')->latest()->get(),
            'expenseTypes' => ExpenseType::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_type_id' => 'required|exists:expense_types,id',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'description' => 'required|string',
            'reference_number' => 'nullable|string',
        ]);

        $validated['paid_by'] = auth()->id();

        Expense::create($validated);
        return back()->with('success', 'Expense recorded.');
    }

    public function storeType(Request $request)
    {
        $request->validate(['name' => 'required|unique:expense_types']);
        ExpenseType::create($request->only('name'));
        return back()->with('success', 'New expense category added.');
    }
}
