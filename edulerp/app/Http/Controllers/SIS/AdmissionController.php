<?php

namespace App\Http\Controllers\SIS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AdmissionApplication;
use App\Models\Grade;
use App\Models\AcademicYear;
use Inertia\Inertia;

class AdmissionController extends Controller
{
    public function index()
    {
        return Inertia::render('SIS/Admissions/Index', [
            'applications' => AdmissionApplication::with(['grade', 'academicYear'])->latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('SIS/Admissions/Create', [
            'grades' => Grade::orderBy('order_sequence')->get(),
            'academicYears' => AcademicYear::where('is_current', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'applicant_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'grade_id' => 'required|exists:grades,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'parent_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:20',
            'parent_email' => 'required|email|max:255',
            'notes' => 'nullable|string',
        ]);

        // Generate application number
        $count = AdmissionApplication::where('academic_year_id', $validated['academic_year_id'])->count();
        $validated['application_number'] = 'APP-' . date('Y') . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        $validated['status'] = 'pending';

        AdmissionApplication::create($validated);

        return redirect()->route('sis.admissions.index')->with('success', 'Admission application submitted successfully!');
    }

    public function show(AdmissionApplication $application)
    {
        $application->load(['grade', 'academicYear']);
        return Inertia::render('SIS/Admissions/Show', [
            'application' => $application,
        ]);
    }

    public function approve(AdmissionApplication $application)
    {
        if ($application->status === 'converted') {
            return back()->with('error', 'This application has already been converted to a student profile.');
        }

        // 1. Create Student Profile
        $nameParts = explode(' ', $application->applicant_name, 2);
        
        $student = \App\Models\Student::create([
            'first_name' => $nameParts[0],
            'last_name' => $nameParts[1] ?? '',
            'date_of_birth' => $application->date_of_birth,
            'gender' => $application->gender,
            'status' => 'active',
            'academic_year_id' => $application->academic_year_id,
            'admission_date' => now(),
            'admission_number' => 'ADM-' . date('Y') . '-' . str_pad(\App\Models\Student::count() + 1, 4, '0', STR_PAD_LEFT),
        ]);

        // 2. Create Parent Profile
        $parent = \App\Models\StudentParent::create([
            'student_id' => $student->id,
            'name' => $application->parent_name,
            'phone' => $application->parent_phone,
            'email' => $application->parent_email,
            'relation' => 'Guardian',
        ]);

        // 3. Optional: Create User account for the parent
        $user = \App\Models\User::firstOrCreate(
            ['email' => $application->parent_email],
            [
                'name' => $application->parent_name,
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]
        );
        
        $user->assignRole('parent'); // Ensure parent role exists
        $parent->update(['user_id' => $user->id]);

        $application->update(['status' => 'approved']);
        
        return redirect()->route('sis.students.show', $student->id)
            ->with('success', 'Application successfully converted to student profile!');
    }
}
