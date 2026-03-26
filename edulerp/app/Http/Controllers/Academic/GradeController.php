<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Grade;
use App\Models\Subject;
use Inertia\Inertia;

class GradeController extends Controller
{
    public function index()
    {
        return Inertia::render('Academic/Grades/Index', [
            'grades' => Grade::with(['sections', 'subjects'])->get(),
            'availableSubjects' => Subject::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:grades,name',
            'code' => 'required|string|max:50|unique:grades,code',
            'description' => 'nullable|string',
            'subject_ids' => 'nullable|array',
        ]);

        $grade = Grade::create($validated);

        if ($request->has('subject_ids')) {
            $grade->subjects()->sync($request->subject_ids);
        }

        return back()->with('success', 'Grade created successfully!');
    }

    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:grades,name,' . $grade->id,
            'code' => 'required|string|max:50|unique:grades,code,' . $grade->id,
            'description' => 'nullable|string',
        ]);

        $grade->update($validated);

        if ($request->has('subject_ids')) {
            $grade->subjects()->sync($request->subject_ids);
        }

        return back()->with('success', 'Grade updated successfully!');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return back()->with('success', 'Grade removed.');
    }
}
