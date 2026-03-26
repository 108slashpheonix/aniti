<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Academic\Schedule;
use App\Models\Section;
use App\Models\Subject;
use App\Models\AcademicYear;
use Inertia\Inertia;

class ScheduleController extends Controller
{
    public function index()
    {
        return Inertia::render('Academic/Schedules/Index', [
            'schedules' => Schedule::with(['section.grade', 'subject'])->get(),
            'sections' => Section::with('grade')->get(),
            'subjects' => Subject::all(),
            'academicYears' => AcademicYear::where('status', 'active')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'academic_year_id' => 'required|exists:academic_years,id',
            'room_number' => 'nullable|string',
        ]);

        // Basic conflict check for Section/Day/Time (Placeholder for more robust implementation)
        $conflict = Schedule::where('section_id', $validated['section_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                      ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
            })->exists();

        if ($conflict) {
            return back()->with('error', 'Conflict detected! This section already has a class scheduled during this time.');
        }

        Schedule::create($validated);

        return back()->with('success', 'Class scheduled successfully!');
    }
}
