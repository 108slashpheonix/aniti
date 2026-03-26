<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Tenant;
use Inertia\Inertia;

class TenantController extends Controller
{
    public function index()
    {
        return Inertia::render('SuperAdmin/Tenants/Index', [
            'tenants' => Tenant::with('domains')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|string|unique:tenants,id', // slug like 'school1'
            'name' => 'required|string',
            'domain' => 'required|string|unique:domains,domain',
            'email' => 'required|email', // Admin email for the school
            'password' => 'required|string',
        ]);

        $tenant = Tenant::create([
            'id' => $validated['id'],
            'name' => $validated['name'],
            'status' => 'active',
            'plan' => 'trial',
        ]);

        $tenant->domains()->create([
            'domain' => $validated['domain'],
        ]);

        // The stancl/tenancy automatically runs migrations. We need to manually run seeds.
        \Illuminate\Support\Facades\Artisan::call('tenants:seed', [
            '--tenants' => [$tenant->id],
        ]);

        // Create the school admin user in the tenant database
        $tenant->run(function () use ($validated) {
            $user = \App\Models\User::create([
                'name' => 'School Admin',
                'email' => $validated['email'],
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            ]);

            $user->assignRole('school_admin');
        });

        return redirect()->back()->with('success', 'School provisioned successfully!');
    }
}
