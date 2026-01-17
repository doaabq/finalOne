<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JobPost;
use App\Models\Application;
use App\Models\Employer;
use App\Models\Applicant;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
    /**
     * عرض Dashboard للمتقدم
     */
public function applicantDashboard()
{
    $user = Auth::user();
    
    if ($user->role !== 'applicant') {
        return redirect('/');
    }
    
    // 1. تأكد من وجود applicant
    $applicant = Applicant::firstOrCreate(
        ['user_id' => $user->id],
        ['phone' => null, 'cv' => null, 'skills' => null]
    );
    
    // 2. إحصائيات بسيطة ومضمونة
    $stats = [
        // عدد التقديمات: طريقة مباشرة مضمونة
        'total_applications' => DB::table('applications')
                                 ->where('applicant_id', $applicant->id)
                                 ->count(),
        
        // الوظائف المتاحة: جميع الوظائف (حتى بدون status)
        'total_jobs_available' => DB::table('job_posts')->count(),
        
        // أحدث الوظائف
        'recent_jobs' => JobPost::latest()->take(5)->get(),
    ];
    
    return view('applicant.dashboard', compact('stats'));
}
    
    /**
     * عرض Dashboard لصاحب العمل
     */
public function employerDashboard()
{
    $user = Auth::user();
    
    if ($user->role !== 'employer') {
        return redirect('/');
    }
    
    // أولاً: ابحث عن employer المرتبط بهذا user
    $employer = Employer::where('user_id', $user->id)->first();
    
    if (!$employer) {
        $employer = Employer::create([
            'user_id' => $user->id,
            'company_name' => 'شركة ' . $user->name,
        ]);
    }
    
    // الآن استخدم employer_id الصحيح
    $employer_id = $employer->id;
    
    $stats = [
        'total_jobs' => JobPost::where('employer_id', $employer_id)->count(),
        'active_jobs' => JobPost::where('employer_id', $employer_id)
                               ->where('status', 'active')
                               ->count(),
        'total_applications' => Application::whereHas('job', function($query) use ($employer_id) {
            $query->where('employer_id', $employer_id);
        })->count(),
        'recent_applications' => Application::whereHas('job', function($query) use ($employer_id) {
            $query->where('employer_id', $employer_id);
        })
        ->with(['applicant.user', 'job'])
        ->latest()
        ->take(5)
        ->get(),
    ];
    
    return view('employer.dashboard', ['stats' => $stats]);
}
}