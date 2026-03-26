<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [\App\Http\Controllers\Auth\AuthController::class, 'create'])->name('login');
        Route::post('/login', [\App\Http\Controllers\Auth\AuthController::class, 'store']);
        Route::get('/forgot-password', [\App\Http\Controllers\Auth\PasswordController::class, 'create'])->name('password.request');
        Route::post('/forgot-password', [\App\Http\Controllers\Auth\PasswordController::class, 'store'])->name('password.email');
        Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\NewPasswordController::class, 'create'])->name('password.reset');
        Route::post('/reset-password', [\App\Http\Controllers\Auth\NewPasswordController::class, 'store'])->name('password.update');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', function () {
            try {
                $stats = [
                    'students'     => \Illuminate\Support\Facades\DB::table('students')->count(),
                    'applications' => \Illuminate\Support\Facades\DB::table('admission_applications')->count(),
                    'staff'        => \Illuminate\Support\Facades\DB::table('staff')->count(),
                    'fees'         => \Illuminate\Support\Facades\DB::table('fee_payments')
                                        ->whereMonth('payment_date', now()->month)->sum('amount') ?? 0,
                ];
            } catch (\Exception $e) {
                $stats = ['students' => 0, 'applications' => 0, 'staff' => 0, 'fees' => 0];
            }

            return inertia('Dashboard/Admin', [
                'school' => tenant('name'),
                'stats'  => $stats,
            ]);
        })->name('dashboard');
        
        // SIS - Student Information System
        Route::group(['prefix' => 'sis', 'as' => 'sis.'], function () {
            Route::get('/admissions', [\App\Http\Controllers\SIS\AdmissionController::class, 'index'])->name('admissions.index');
            Route::get('/admissions/create', [\App\Http\Controllers\SIS\AdmissionController::class, 'create'])->name('admissions.create');
            Route::post('/admissions', [\App\Http\Controllers\SIS\AdmissionController::class, 'store'])->name('admissions.store');
            Route::get('/admissions/{application}', [\App\Http\Controllers\SIS\AdmissionController::class, 'show'])->name('admissions.show');
            Route::post('/admissions/{application}/approve', [\App\Http\Controllers\SIS\AdmissionController::class, 'approve'])->name('admissions.approve');
            
            Route::resource('students', \App\Http\Controllers\SIS\StudentController::class);
        });

        // Academic Management
        Route::group(['prefix' => 'academic', 'as' => 'academic.'], function () {
            Route::resource('grades', \App\Http\Controllers\Academic\GradeController::class);
            Route::resource('sections', \App\Http\Controllers\Academic\SectionController::class);
            Route::resource('subjects', \App\Http\Controllers\Academic\SubjectController::class);
            Route::resource('years', \App\Http\Controllers\Academic\AcademicYearController::class);
            Route::resource('schedules', \App\Http\Controllers\Academic\ScheduleController::class);
            
            // Examinations
            Route::get('/exams', [\App\Http\Controllers\Academic\ExamController::class, 'index'])->name('exams.index');
            Route::post('/exams', [\App\Http\Controllers\Academic\ExamController::class, 'store'])->name('exams.store');
            Route::post('/exams/schedules', [\App\Http\Controllers\Academic\ExamController::class, 'storeSchedule'])->name('exams.schedules.store');
            Route::get('/exams/marks/{schedule}', [\App\Http\Controllers\Academic\ExamController::class, 'markEntry'])->name('exams.marks.entry');
            Route::post('/exams/marks/{schedule}', [\App\Http\Controllers\Academic\ExamController::class, 'storeMarks'])->name('exams.marks.store');
        });

        // HR & Staff Management
        Route::group(['prefix' => 'hr', 'as' => 'hr.'], function () {
            Route::resource('staff', \App\Http\Controllers\HR\StaffController::class);
            Route::resource('leaves', \App\Http\Controllers\HR\LeaveController::class);
            Route::resource('payroll', \App\Http\Controllers\HR\PayrollController::class);
        });

        // Finance Management
        Route::group(['prefix' => 'finance', 'as' => 'finance.'], function () {
            Route::get('/fees', [\App\Http\Controllers\Finance\FeeController::class, 'index'])->name('fees.index');
            Route::post('/fees/heads', [\App\Http\Controllers\Finance\FeeController::class, 'storeHead'])->name('fees.heads.store');
            Route::post('/fees/structures', [\App\Http\Controllers\Finance\FeeController::class, 'storeStructure'])->name('fees.structures.store');
            Route::resource('expenses', \App\Http\Controllers\Finance\ExpenseController::class);
        });

        // Communication Management (Phase 7)
        Route::group(['prefix' => 'communication', 'as' => 'communication.'], function () {
            Route::get('/', [\App\Http\Controllers\Communication\CommunicationController::class, 'index'])->name('index');
            Route::post('/circulars', [\App\Http\Controllers\Communication\CommunicationController::class, 'storeCircular'])->name('circulars.store');
            Route::post('/quick-message', [\App\Http\Controllers\Communication\CommunicationController::class, 'sendQuickMessage'])->name('quick_message.store');
        });

        Route::post('/logout', [\App\Http\Controllers\Auth\AuthController::class, 'destroy'])->name('logout');
    });

    Route::get('/', function () {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }
        return redirect()->route('login');
    });
});
