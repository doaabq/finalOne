<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            لوحة تحكم الباحث عن عمل
        </h2>
    </x-slot>

    <div class="p-6 bg-white shadow rounded-lg">
        <!-- رسالة ترحيب -->
        <div class="mb-6">
            <p class="text-gray-700 text-lg">
                مرحبًا <span class="font-semibold">{{ Auth::user()->name }}</span>! 👋 
                يمكنك تصفح الوظائف والتقديم عليها بسهولة من هنا.
            </p>
        </div>

        <!-- الإحصائيات البسيطة -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
<!-- إجمالي الطلبات المقدمة -->
<div class="bg-blue-50 p-6 rounded-lg border border-blue-200 hover:bg-blue-100 transition cursor-pointer"
     onclick="window.location='{{ route('applicant.applications') }}'">
    <h3 class="text-lg font-semibold text-blue-800 mb-2">إجمالي الطلبات المقدمة</h3>
    <p class="text-3xl font-bold text-blue-600">{{ $stats['total_applications'] ?? 0 }}</p>
    <p class="text-sm text-blue-600 mt-2">
        <a href="{{ route('applicant.applications') }}" 
           class="hover:text-blue-800 underline">
            عرض جميع طلباتي
        </a>
    </p>
</div>
            
            <!-- الوظائف المتاحة -->
            <div class="bg-green-50 p-6 rounded-lg border border-green-200">
                <h3 class="text-lg font-semibold text-green-800 mb-2">الوظائف المتاحة</h3>
                <p class="text-3xl font-bold text-green-600">{{ $stats['total_jobs_available'] ?? 0 }}</p>
                <p class="text-sm text-green-600 mt-2">وظائف يمكنك التقدم عليها</p>
            </div>
        </div>

        <!-- زر عرض الوظائف -->
        <div class="mb-8">
            <a href="{{ route('applicant.jobs') }}" 
               class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                📋 عرض جميع الوظائف
            </a>
        </div>

        <!-- إحصائيات سريعة -->
<div class="mt-6 p-4 bg-gray-50 rounded-lg">
    <h4 class="font-medium text-gray-700 mb-2">ملخص سريع</h4>
    <div class="grid grid-cols-2 gap-4">
        <div class="text-center">
            <div class="text-2xl font-bold text-blue-600">{{ $stats['total_applications'] ?? 0 }}</div>
            <div class="text-sm text-gray-600">طلبات مقدمها</div>
        </div>
        <div class="text-center">
            <div class="text-2xl font-bold text-green-600">{{ $stats['total_jobs_available'] ?? 0 }}</div>
            <div class="text-sm text-gray-600">وظائف متاحة</div>
        </div>
    </div>
</div>

        <!-- الوظائف الحديثة -->
<!-- الوظائف الحديثة -->
@if(isset($stats['recent_jobs']) && $stats['recent_jobs']->count() > 0)
<div class="mt-8">
    <h3 class="text-xl font-bold mb-4 text-gray-800">أحدث الوظائف المتاحة</h3>
    <div class="space-y-4">
        @foreach($stats['recent_jobs'] as $job)
        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <!-- عنوان الوظيفة -->
                    <h4 class="font-semibold text-lg text-gray-800 mb-1">{{ $job->title }}</h4>
                    
                    <!-- معلومات الوظيفة -->
                    <div class="flex flex-wrap gap-3 mb-2">
                        <!-- اسم الشركة -->
                        @if($job->employer && $job->employer->user)
                        <div class="flex items-center text-gray-600 text-sm">
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            {{ $job->employer->user->name }}
                        </div>
                        @endif
                        
                        <!-- تاريخ النشر -->
                        <div class="flex items-center text-gray-500 text-sm">
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $job->created_at->diffForHumans() }}
                            <span class="mr-1">({{ $job->created_at->format('Y-m-d') }})</span>
                        </div>
                    </div>
                    
                    <!-- وصف مختصر -->
                    <p class="text-gray-600 text-sm mb-3">{{ Str::limit($job->description, 120) }}</p>
                    
                    <!-- المهارات -->
                    @if($job->skills)
                    <div class="mt-2">
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full">
                            {{ $job->skills }}
                        </span>
                    </div>
                    @endif
                </div>
                
                <!-- زر التقديم -->
                <div class="ml-4 flex-shrink-0">
                    <a href="{{ route('applicant.jobDetails', $job->id) }}" 
                       class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition whitespace-nowrap">
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        التقديم
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

    </div>
</x-app-layout>