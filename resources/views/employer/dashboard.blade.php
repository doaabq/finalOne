<x-app-layout>
    <x-slot name="header">
        <div class="bg-blue-600 p-4 rounded-t-lg">
            <h2 class="font-bold text-2xl text-white">لوحة تحكم الشركة</h2>
        </div>
    </x-slot>

    <div class="mt-6 p-6 bg-white rounded-lg shadow-md">
        <!-- رسالة ترحيب مبسطة -->
        <div class="mb-8">
            <p class="text-gray-700 text-lg">
                مرحبًا <span class="font-semibold">{{ Auth::user()->name }}</span>! 
                يمكنك إدارة وظائفك وطلبات التقديم من هنا.
            </p>
        </div>

        <!-- الإحصائيات -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                <h3 class="text-lg font-semibold text-blue-800 mb-2">إجمالي الوظائف</h3>
                <p class="text-3xl font-bold text-blue-600">{{ $stats['total_jobs'] ?? 0 }}</p>
                @if(isset($stats['active_jobs']))
                <p class="text-sm text-blue-600 mt-2">{{ $stats['active_jobs'] }} وظيفة نشطة</p>
                @endif
            </div>
            
            <div class="bg-green-50 p-6 rounded-lg border border-green-200">
                <h3 class="text-lg font-semibold text-green-800 mb-2">إجمالي طلبات التقديم</h3>
                <p class="text-3xl font-bold text-green-600">{{ $stats['total_applications'] ?? 0 }}</p>
            </div>
            
            <!-- الإجراءات السريعة -->
<div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
    <h3 class="text-lg font-semibold text-gray-800 mb-2">إجراءات سريعة</h3> <!-- غيرت للون gray-800 -->
    <div class="mt-4 space-y-2">
        <a href="{{ route('employer.createJob') }}" 
           class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded-lg font-medium transition">
           ➕ إضافة وظيفة جديدة
        </a>
        <a href="{{ route('employer.applications') }}" 
           class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-2 rounded-lg font-medium transition">
           📄 عرض طلبات التقديم
        </a>
        <a href="{{ route('employer.jobs') }}" 
           class="block w-full bg-green-600 hover:bg-gray-700 text-white text-center py-2 rounded-lg font-medium transition">
عرض جميع الوظائف          </a>
    </div>
</div>

        <!-- الطلبات الحديثة -->
        @if(isset($stats['recent_applications']) && $stats['recent_applications']->count() > 0)
        <div class="mt-8">
            <h3 class="text-xl font-bold mb-4 text-gray-800">أحدث طلبات التقديم</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="py-3 px-4 text-right text-sm font-semibold text-gray-700 border-b">المتقدم</th>
                            <th class="py-3 px-4 text-right text-sm font-semibold text-gray-700 border-b">الوظيفة</th>
                            <th class="py-3 px-4 text-right text-sm font-semibold text-gray-700 border-b">تاريخ التقديم</th>
                            <th class="py-3 px-4 text-right text-sm font-semibold text-gray-700 border-b">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['recent_applications'] as $application)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-3 px-4 border-b">
                                <div class="font-medium text-gray-800">
                                    {{ optional($application->applicant->user)->name ?? 'غير معروف' }}
                                </div>
                            </td>
                            <td class="py-3 px-4 border-b">
                                <div class="text-gray-700">{{ optional($application->job)->title ?? 'غير معروف' }}</div>
                            </td>
                            <td class="py-3 px-4 border-b text-gray-600 text-sm">
                                {{ $application->created_at->diffForHumans() }}
                            </td>
                            <td class="py-3 px-4 border-b">
                                <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm">عرض التفاصيل</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="mt-8 p-6 bg-gray-50 rounded-lg text-center">
            <p class="text-gray-600">لا توجد طلبات تقديم حديثة حتى الآن.</p>
            <p class="text-gray-500 text-sm mt-2">عندما يقدم المتقدمون على وظائفك، ستظهر هنا.</p>
        </div>
        @endif

        <!-- زر إضافة وظيفة (اختياري) -->
        <div class="mt-8 pt-6 border-t border-gray-200">
            <a href="{{ route('employer.createJob') }}" 
               class="inline-block px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
               ➕ إضافة وظيفة جديدة
            </a>
        </div>
    </div>
</x-app-layout>