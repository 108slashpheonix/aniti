<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Academic\Exam;
use App\Models\Academic\ExamSchedule;
use App\Models\Academic\StudentMark;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\AcademicYear;
use App\Models\Student;
use Inertia\Inertia;

class ExamController extends Controller
{
    public function index()
    {
        return Inertia::render('Academic/Exams/Index', [
            'exams' => Exam::with('academicYear')->latest()->get(),
            'academicYears' => AcademicYear::where('status', 'active')->get(),
            'grades' => Grade::all(),
            'subjects' => Subject::all(),
            'schedules' => ExamSchedule::with(['exam', 'grade', 'subject'])->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'academic_year_id' => 'required|exists:academic_years,id',
            'start_date' => 'required|date',
        ]);

        Exam::create($validated);
        return back()->with('success', 'Exam session created.');
    }

    public function storeSchedule(Request $request)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'grade_id' => 'required|exists:grades,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        ExamSchedule::create($validated);
        return back()->with('success', 'Exam scheduled.');
    }

    public function markEntry(ExamSchedule $schedule)
    {
        // Get all students in the grade relevant to this schedule
        $students = Student::where('current_grade_id', $schedule->grade_id)->get();
        
        $marks = StudentMark::where('exam_schedule_id', $schedule->id)->get()->keyBy('student_id');

        return Inertia::render('Academic/Exams/MarkEntry', [
            'schedule' => $schedule->load(['exam', 'subject', 'grade']),
            'students' => $students,
            'existingMarks' => $marks,
        ]);
    }

    public function storeMarks(Request $request, ExamSchedule $schedule)
    {
        $data = $request->input('marks'); // Array of {student_id, marks_obtained}

        foreach ($data as $item) {
            StudentMark::updateOrCreate(
                ['exam_schedule_id' => $schedule->id, 'student_id' => $item['student_id']],
                ['marks_obtained' => $item['marks_obtained'], 'attendance_status' => $item['attendance_status'] ?? 'present']
            );
        }

        return redirect()->route('academic.exams.index')->with('success', 'Marks recorded successfully.');
    }
}
