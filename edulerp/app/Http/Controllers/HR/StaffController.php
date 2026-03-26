<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\HR\Staff;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class StaffController extends Controller
{
    public function index()
    {
        return Inertia::render('HR/Staff/Index', [
            'staffs' => Staff::with('user')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('HR/Staff/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email|unique:users,email',
            'phone' => 'required|string|max:20',
            'designation' => 'required|string',
            'department' => 'nullable|string',
            'date_of_joining' => 'required|date',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'role' => 'required|in:teacher,accountant,librarian,receptionist,admin',
        ]);

        // 1. Create User account
        $user = User::create([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make('password123'), // Default password
        ]);

        $user->assignRole($validated['role']);

        // 2. Create Staff Profile
        $count = Staff::count();
        $employeeId = 'EMP-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        Staff::create([
            'employee_id' => $employeeId,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'designation' => $validated['designation'],
            'department' => $validated['department'],
            'date_of_joining' => $validated['date_of_joining'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'user_id' => $user->id,
            'status' => 'active',
        ]);

        return redirect()->route('hr.staff.index')->with('success', "Staff account $employeeId created successfully!");
    }

    public function show(Staff $staff)
    {
        return Inertia::render('HR/Staff/Show', [
            'staff' => $staff->load('user'),
        ]);
    }
}
