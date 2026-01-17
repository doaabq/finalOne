<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\EmployerController;
use App\Http\Middleware\CheckRole;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'applicant') {
        return redirect()->route('applicant.dashboard');
    }

    if (auth()->user()->role === 'employer') {
        return redirect()->route('employer.dashboard');
    }

    abort(403);
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Dashboard Routes (الإحصائيات) - ✅ هذه هي المسؤولة عن الإحصائيات
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', CheckRole::class . ':applicant'])->group(function () {
    Route::get('/applicant/dashboard', [DashboardController::class, 'applicantDashboard'])
        ->name('applicant.dashboard');
});

Route::middleware(['auth', CheckRole::class . ':employer'])->group(function () {
    Route::get('/employer/dashboard', [DashboardController::class, 'employerDashboard'])
        ->name('employer.dashboard');
});

/*
|--------------------------------------------------------------------------
| Applicant Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', CheckRole::class . ':applicant'])->group(function () {
    // ❌ أزلنا هذا السطر لأنه مكرر مع الأعلى
    // Route::get('/applicant/dashboard', [ApplicantController::class, 'dashboard'])

    Route::get('/applicant/jobs', [ApplicantController::class, 'jobs'])
        ->name('applicant.jobs');

    Route::get('/applicant/jobs/{id}', [ApplicantController::class, 'jobDetails'])
        ->name('applicant.jobDetails');

    Route::post('/applicant/jobs/{id}/apply', [ApplicantController::class, 'applyJob'])
        ->name('applications.store');

    Route::get('/applicant/applications', [ApplicantController::class, 'myApplications'])
        ->name('applicant.applications');

    Route::delete('/applicant/applications/{id}', [ApplicantController::class, 'destroyApplication'])
        ->name('applicant.destroyApplication');
});

/*
|--------------------------------------------------------------------------
| Employer Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', CheckRole::class . ':employer'])->group(function () {
    // ❌ أزلنا هذا السطر لأنه مكرر مع الأعلى
    // Route::get('/employer/dashboard', [EmployerController::class, 'dashboard'])

    Route::get('/employer/jobs', [EmployerController::class, 'jobs'])
        ->name('employer.jobs');

    Route::get('/employer/jobs/create', [EmployerController::class, 'createJob'])
        ->name('employer.createJob');

    Route::post('/employer/jobs/store', [EmployerController::class, 'storeJob'])
        ->name('employer.storeJob');

    Route::get('/employer/applications', [EmployerController::class, 'applications'])
        ->name('employer.applications');

    Route::get('/employer/jobs/{id}/edit', [EmployerController::class, 'editJob'])
        ->name('employer.editJob');

    Route::put('/employer/jobs/{id}', [EmployerController::class, 'updateJob'])
        ->name('employer.updateJob');

    Route::delete('/employer/jobs/{id}', [EmployerController::class, 'destroyJob'])
        ->name('employer.destroyJob');

    Route::post('/employer/jobs/{id}/toggle-status', [EmployerController::class, 'toggleJobStatus'])
        ->name('employer.toggleJobStatus');

    Route::get('/employer/company/edit', [EmployerController::class, 'editCompany'])
        ->name('employer.editCompany');

    Route::post('/employer/company/update', [EmployerController::class, 'updateCompany'])
        ->name('employer.updateCompany');

        Route::post('/employer/applications/{id}/status', [EmployerController::class, 'updateApplicationStatus'])
        ->name('employer.updateApplicationStatus');
        Route::middleware(['auth', CheckRole::class . ':employer'])->group(function () {

    Route::get('/employer/download-cv/{filename}', [EmployerController::class, 'downloadCV'])
        ->name('employer.downloadCV');
});
});

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Profile (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Test Routes
|--------------------------------------------------------------------------
*/
Route::get('/test-fix', function() {
    $user = \App\Models\User::where('role', 'applicant')->first();
    
    if (!$user) return "لا يوجد مستخدم applicant";
    
    $applicant = $user->applicant;
    $data = [
        'user_id' => $user->id,
        'applicant_id' => $applicant ? $applicant->id : 'NULL',
        'applications_count' => $applicant ? $applicant->applications()->count() : 0,
        'applications_direct' => $applicant ? \App\Models\Application::where('applicant_id', $applicant->id)->count() : 0,
        'applications_with_user_id' => \App\Models\Application::where('applicant_id', $user->id)->count(),
    ];
    
    if ($data['applications_with_user_id'] > 0) {
        $data['needs_fix'] = 'نعم، هناك ' . $data['applications_with_user_id'] . ' تقديم بحاجة تصحيح';
    } else {
        $data['needs_fix'] = 'لا، البيانات سليمة';
    }
    
    return response()->json($data);
});

Route::get('/test-simple-stats', function() {
    $user = \Illuminate\Support\Facades\Auth::user();
    
    if (!$user) return "سجل دخول أولاً";
    
    $applicant = \App\Models\Applicant::where('user_id', $user->id)->first();
    
    $data = [
        'user_id' => $user->id,
        'applicant_id' => $applicant ? $applicant->id : 'NULL',
        'applications_in_db' => $applicant ? \Illuminate\Support\Facades\DB::table('applications')
            ->where('applicant_id', $applicant->id)
            ->count() : 0,
        'jobs_in_db' => \Illuminate\Support\Facades\DB::table('job_posts')->count(),
    ];
    
    return response()->json($data);
});

require __DIR__.'/auth.php';