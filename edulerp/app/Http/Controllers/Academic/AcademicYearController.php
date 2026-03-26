<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AcademicYear;
use Inertia\Inertia;

class AcademicYearController extends Controller
{
    public function index()
    {
        return Inertia::render('Academic/Years/Index', [
            'years' => AcademicYear::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,inactive,past',
        ]);

        if ($validated['status'] === 'active') {
            AcademicYear::where('status', 'active')->update(['status' => 'inactive']);
        }

        AcademicYear::create($validated);

        return back()->with('success', 'Academic Year registered.');
    }
}
