<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Section;
use App\Models\Grade;
use Inertia\Inertia;

class SectionController extends Controller
{
    public function index()
    {
        return Inertia::render('Academic/Sections/Index', [
            'sections' => Section::with('grade')->get(),
            'grades' => Grade::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'grade_id' => 'required|exists:grades,id',
            'name' => 'required|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'room_number' => 'nullable|string',
        ]);

        Section::create($validated);

        return back()->with('success', 'Section created successfully!');
    }

    public function update(Request $request, Section $section)
    {
        $validated = $request->validate([
            'grade_id' => 'required|exists:grades,id',
            'name' => 'required|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'room_number' => 'nullable|string',
        ]);

        $section->update($validated);

        return back()->with('success', 'Section updated successfully!');
    }

    public function destroy(Section $section)
    {
        $section->delete();
        return back()->with('success', 'Section removed.');
    }
}
