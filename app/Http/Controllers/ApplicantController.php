<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ApplicantController extends Controller
{

public function dashboard()
{
    return redirect()->route('applicant.dashboard'); // توجيه للـ DashboardController
}

public function jobs()
{
    // استخدم paginate() بدلاً من get()
    $jobs = JobPost::with(['employer.user'])
                  ->where('status', 'active')
                  ->latest()
                  ->paginate(10); // 10 وظائف في كل صفحة
    
    return view('applicant.jobs', compact('jobs'));
}
public function jobDetails($id)
{
    $job = JobPost::findOrFail($id);
    return view('applicant.jobDetails', compact('job'));
}


public function applyJob(Request $request, $id)
{
    $request->validate([
        'cv' => 'required|mimes:pdf,doc,docx|max:2048',
        'cover_letter' => 'nullable|string',
    ]);

    $cvPath = $request->file('cv')->store('cvs', 'public');
    
    // الحصول على Applicant المرتبط بالمستخدم الحالي
    $applicant = Auth::user()->applicant;
    
    // إذا لم يكن لدى المستخدم ملف applicant، ننشئه تلقائياً
    if (!$applicant) {
        $applicant = Applicant::create([
            'user_id' => Auth::id(),
            'phone' => null,
            'cv' => null,
            'skills' => null,
        ]);
    }

    Application::create([
        'job_id' => $id,
        'applicant_id' => $applicant->id, // استخدام applicant.id وليس user.id
        'cv' => $cvPath,
        'cover_letter' => $request->cover_letter,
    ]);

    return back()->with('success', 'تم إرسال طلبك بنجاح ✅');
}
/**
 * عرض طلبات المتقدم
 */
public function myApplications()
{
    $applicant = auth()->user()->applicant;
    
    if (!$applicant) {
        return view('applicant.applications', ['applications' => collect()]);
    }
    
    $applications = $applicant->applications()
                              ->with('job.employer.user')
                              ->latest()
                              ->get();
    
    return view('applicant.applications', compact('applications'));
}

/**
 * حذف طلب التقديم
 */
public function destroyApplication($id)
{
    $application = Application::where('applicant_id', auth()->user()->applicant->id)
                              ->findOrFail($id);
    
    $application->delete();
    
    return back()->with('success', 'تم سحب طلب التقديم بنجاح');
}
}