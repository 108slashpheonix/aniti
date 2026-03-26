<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\HR\StaffLeaveApplication;
use App\Models\HR\LeaveType;
use App\Models\HR\Staff;
use Inertia\Inertia;

class LeaveController extends Controller
{
    public function index()
    {
        return Inertia::render('HR/Leaves/Index', [
            'applications' => StaffLeaveApplication::with(['staff', 'leaveType'])->latest()->get(),
            'leaveTypes' => LeaveType::all(),
            'staffs' => Staff::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string',
        ]);

        // Calculate days
        $start = new \DateTime($validated['from_date']);
        $end = new \DateTime($validated['to_date']);
        $validated['number_of_days'] = $end->diff($start)->format("%a") + 1;
        $validated['status'] = 'pending';

        StaffLeaveApplication::create($validated);

        return back()->with('success', 'Leave application submitted.');
    }

    public function approve(StaffLeaveApplication $leave)
    {
        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Leave approved!');
    }
}
