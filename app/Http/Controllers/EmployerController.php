<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobPost;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;
use App\Models\Employer;

class EmployerController extends Controller
{


    // قائمة الوظائف المنشورة
public function jobs()
{
    $employer = auth()->user()->employer;

    $jobs = $employer->jobPosts()
                     ->withCount('applications') // أضف هذا السطر
                     ->latest()
                     ->get();

    return view('employer.jobs', compact('jobs'));
}

    // نموذج إضافة وظيفة
    public function createJob()
    {
        return view('employer.createJob');
    }

    // حفظ الوظيفة الجديدة
    public function storeJob(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'skills' => 'required|string',
        ]);

$employer = auth()->user()->employer;

JobPost::create([
    'title' => $request->title,
    'description' => $request->description,
    'skills' => $request->skills,
    'employer_id' => $employer->id, // ✅ الصحيح
]);


        return redirect()->route('employer.jobs')->with('success', 'تم إضافة الوظيفة بنجاح!');
    }

    // عرض طلبات التقديم
public function applications()
{
    $employer = auth()->user()->employer;
    
    if (!$employer) {
        return view('employer.applications', [
            'applications' => collect()
        ]);
    }
    
    // 🔥 التصحيح المهم: تحميل العلاقات بالكامل
    $applications = Application::whereHas('job', function ($query) use ($employer) {
        $query->where('employer_id', $employer->id);
    })
    ->with([
        // 1. أولاً: applicant مع user
        'applicant.user' => function($query) {
            $query->select('id', 'name', 'email'); // اختيار الحقول المطلوبة فقط
        },
        // 2. ثم: job مع employer
        'job.employer.user',
        // 3. أيضاً: معلومات applicant الإضافية
        'applicant' => function($query) {
            $query->select('id', 'user_id', 'phone', 'skills', 'cv');
        }
    ])
    ->latest()
    ->get();
    
    return view('employer.applications', compact('applications'));
}

/**
 * عرض نموذج تعديل الوظيفة
 */
public function editJob($id)
{
    $job = JobPost::where('employer_id', auth()->user()->employer->id)
                  ->findOrFail($id);
    
    return view('employer.editJob', compact('job'));
}

/**
 * تحديث الوظيفة
 */
public function updateJob(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'skills' => 'required|string',
    ]);

    $job = JobPost::where('employer_id', auth()->user()->employer->id)
                  ->findOrFail($id);

    $job->update([
        'title' => $request->title,
        'description' => $request->description,
        'skills' => $request->skills,
    ]);

    return redirect()->route('employer.jobs')
                     ->with('success', 'تم تحديث الوظيفة بنجاح!');
}

/**
 * حذف الوظيفة
 */
public function destroyJob($id)
{
    $job = JobPost::where('employer_id', auth()->user()->employer->id)
                  ->findOrFail($id);

    $job->delete();

    return redirect()->route('employer.jobs')
                     ->with('success', 'تم حذف الوظيفة بنجاح!');
}

/**
 * تغيير حالة الوظيفة (نشطة/غير نشطة)
 */
public function toggleJobStatus($id)
{
    $employer = auth()->user()->employer;
    
    if (!$employer) {
        return back()->with('error', 'لا يوجد ملف شركة!');
    }
    
    $job = JobPost::where('employer_id', $employer->id)
                  ->findOrFail($id);

    $job->update([
        'status' => ($job->status === 'active') ? 'inactive' : 'active'
    ]);

    return back()->with('success', 'تم تغيير حالة الوظيفة!');
}
/**
 * عرض صفحة تعديل معلومات الشركة
 */
public function editCompany()
{
    $employer = auth()->user()->employer;
    
    if (!$employer) {
        $employer = Employer::create([
            'user_id' => auth()->id(),
            'company_name' => 'شركتي',
            'company_description' => null,
            'location' => null,
        ]);
    }
    
    return view('employer.editCompany', compact('employer'));
}

/**
 * تحديث معلومات الشركة
 */
public function updateCompany(Request $request)
{
    $request->validate([
        'company_name' => 'required|string|max:255',
        'company_description' => 'nullable|string|max:1000',
        'location' => 'nullable|string|max:255',
    ]);
    
    $employer = auth()->user()->employer;
    
    $employer->update([
        'company_name' => $request->company_name,
        'company_description' => $request->company_description,
        'location' => $request->location,
    ]);
    
    return redirect()->route('employer.dashboard')
                     ->with('success', 'تم تحديث معلومات الشركة بنجاح!');
}
public function updateApplicationStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,accepted,rejected'
    ]);
    
    $application = Application::findOrFail($id);
    $application->update(['status' => $request->status]);
    
    return back()->with('success', 'تم تحديث حالة الطلب بنجاح!');
}
}
