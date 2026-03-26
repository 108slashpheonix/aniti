<?php

namespace App\Http\Controllers\SIS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Student;
use Inertia\Inertia;

class StudentController extends Controller
{
    public function index()
    {
        return Inertia::render('SIS/Students/Index', [
            'students' => Student::with(['section.grade', 'academicYear'])->latest()->get(),
        ]);
    }

    public function show(Student $student)
    {
        $student->load(['section.grade', 'academicYear', 'parents']);
        return Inertia::render('SIS/Students/Show', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student)
    {
        $student->load(['section.grade', 'parents']);
        return Inertia::render('SIS/Students/Edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
        ]);

        $student->update($validated);

        return redirect()->route('sis.students.show', $student->id)->with('success', 'Student profile updated!');
    }
}
