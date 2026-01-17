<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 rounded-t-lg shadow">
            <h2 class="font-extrabold text-3xl text-white">جميع الوظائف المتاحة</h2>
            <p class="text-blue-100 mt-2">تصفح وتقدم على الوظائف المناسبة لمهاراتك</p>
        </div>
    </x-slot>

    <div class="mt-6 max-w-6xl mx-auto px-4">
        <!-- فلترة و بحث (اختياري) -->
        <div class="mb-8 bg-white p-4 rounded-xl shadow-sm border border-gray-200">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" 
                           placeholder="🔍 ابحث عن وظيفة (عنوان، مهارات، شركة...)" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition">
                        بحث
                    </button>
                </div>
            </div>
        </div>

        <!-- إحصائيات سريعة -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-5 rounded-xl shadow border border-blue-100">
                <div class="text-blue-600 font-bold text-2xl">{{ $jobs->count() }}</div>
                <div class="text-gray-600 text-sm">إجمالي الوظائف</div>
            </div>
            <div class="bg-white p-5 rounded-xl shadow border border-green-100">
                <div class="text-green-600 font-bold text-2xl">
                    {{ $jobs->where('status', 'active')->count() }}
                </div>
                <div class="text-gray-600 text-sm">وظائف نشطة</div>
            </div>
            <div class="bg-white p-5 rounded-xl shadow border border-purple-100">
                <div class="text-purple-600 font-bold text-2xl">
                    {{ auth()->user()->applicant->applications()->count() ?? 0 }}
                </div>
                <div class="text-gray-600 text-sm">طلباتك المقدمة</div>
            </div>
        </div>

        <!-- قائمة الوظائف -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            @if($jobs->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($jobs as $job)
                <div class="p-6 hover:bg-gray-50 transition-colors">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                        <!-- معلومات الوظيفة -->
                        <div class="flex-1">
                            <!-- العنوان والتاريخ -->
                            <div class="flex flex-wrap items-center gap-3 mb-3">
                                <h3 class="text-xl font-bold text-gray-900">{{ $job->title }}</h3>
                                @if($job->status === 'active')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    نشطة
                                </span>
                                @endif
                            </div>

                            <!-- معلومات الشركة والتاريخ -->
                            <div class="flex flex-wrap gap-4 mb-4 text-sm text-gray-600">
                                <!-- اسم الشركة -->
                                @if($job->employer && $job->employer->user)
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span class="font-medium">{{ $job->employer->user->name }}</span>
                                    @if($job->employer->company_name)
                                    <span class="mr-1"> - {{ $job->employer->company_name }}</span>
                                    @endif
                                </div>
                                @endif

                                <!-- الموقع (إذا موجود) -->
                                @if($job->employer && $job->employer->location)
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $job->employer->location }}
                                </div>
                                @endif

                                <!-- تاريخ النشر -->
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $job->created_at->diffForHumans() }}
                                    <span class="mr-1 text-gray-500">({{ $job->created_at->format('Y-m-d') }})</span>
                                </div>
                            </div>

                            <!-- الوصف -->
                            <p class="text-gray-700 mb-4 line-clamp-2">
                                {{ Str::limit($job->description, 200) }}
                            </p>

                            <!-- المهارات -->
                            @if($job->skills)
                            <div class="mb-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">المهارات المطلوبة:</h4>
                                <div class="flex flex-wrap gap-2">
                                    @php
                                        $skills = explode(',', $job->skills);
                                    @endphp
                                    @foreach($skills as $skill)
                                    <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">
                                        {{ trim($skill) }}
                                    </span>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- الأزرار -->
                        <div class="flex flex-col gap-3 md:w-48">
                            <!-- زر التفاصيل -->
                            <a href="{{ route('applicant.jobDetails', $job->id) }}" 
                               class="w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-3 px-4 rounded-lg font-medium transition shadow hover:shadow-md">
                               <div class="flex items-center justify-center">
                                   <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                   </svg>
                                   عرض التفاصيل
                               </div>
                            </a>

                            <!-- زر التقديم السريع -->
                            @if(auth()->user()->applicant)
                            <form action="{{ route('applications.store', $job->id) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" 
                                        class="w-full bg-green-600 hover:bg-green-700 text-white text-center py-3 px-4 rounded-lg font-medium transition shadow hover:shadow-md">
                                    <div class="flex items-center justify-center">
                                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        تقديم سريع
                                    </div>
                                </button>
                            </form>
                            @endif

                            <!-- هل تقدمت مسبقاً؟ -->
                            @if(auth()->user()->applicant && auth()->user()->applicant->applications()->where('job_id', $job->id)->exists())
                            <div class="text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    مقدم مسبقاً
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <!-- حالة عدم وجود وظائف -->
            <div class="p-12 text-center">
                <svg class="w-20 h-20 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.75 21.5l-.144-.933a2.625 2.625 0 00-1.92-1.918l-.934-.145.934-.144a2.625 2.625 0 001.92-1.92l.144-.933.144.933a2.625 2.625 0 001.92 1.92l.934.144-.934.145a2.625 2.625 0 00-1.92 1.918z"/>
                </svg>
                <h3 class="text-xl font-medium text-gray-500 mb-2">لا توجد وظائف متاحة حالياً</h3>
                <p class="text-gray-400 mb-6">يمكنك العودة لاحقاً أو إضافة وظائف إذا كنت صاحب عمل</p>
                <a href="{{ route('applicant.dashboard') }}" 
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition">
                   ← العودة للوحة التحكم
                </a>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>