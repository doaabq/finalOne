<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 rounded-t-lg shadow">
            <h2 class="font-extrabold text-3xl text-white">طلبات التقديم</h2>
            <p class="text-blue-100 mt-2">عرض وإدارة طلبات التقديم على وظائفك</p>
        </div>
    </x-slot>

    <div class="mt-6 max-w-6xl mx-auto px-4">
        
        @if($applications->isEmpty())
            <div class="p-8 bg-blue-50 rounded-2xl shadow-sm text-center border border-blue-100">
                <svg class="w-16 h-16 mx-auto text-blue-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="text-xl font-medium text-gray-700 mb-2">لا توجد طلبات تقديم حتى الآن</h3>
                <p class="text-gray-600">عندما يقدم المتقدمون على وظائفك، ستظهر هنا.</p>
            </div>
        @else
            <!-- إحصائيات سريعة -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white p-5 rounded-xl shadow border border-blue-100">
                    <div class="text-blue-600 font-bold text-2xl">{{ $applications->count() }}</div>
                    <div class="text-gray-600 text-sm">إجمالي الطلبات</div>
                </div>
                <div class="bg-white p-5 rounded-xl shadow border border-yellow-100">
                    <div class="text-yellow-600 font-bold text-2xl">
                        {{ $applications->where('status', 'pending')->count() }}
                    </div>
                    <div class="text-gray-600 text-sm">قيد المراجعة</div>
                </div>
                <div class="bg-white p-5 rounded-xl shadow border border-green-100">
                    <div class="text-green-600 font-bold text-2xl">
                        {{ $applications->where('status', 'accepted')->count() }}
                    </div>
                    <div class="text-gray-600 text-sm">مقبولة</div>
                </div>
                <div class="bg-white p-5 rounded-xl shadow border border-red-100">
                    <div class="text-red-600 font-bold text-2xl">
                        {{ $applications->where('status', 'rejected')->count() }}
                    </div>
                    <div class="text-gray-600 text-sm">مرفوضة</div>
                </div>
            </div>

            <!-- جدول الطلبات -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    المتقدم
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    الوظيفة
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    تاريخ التقديم
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    الحالة
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    الإجراءات
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($applications as $application)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">
                                        {{ optional(optional($application->applicant)->user)->name ?? 'غير معروف' }}
                                    </div>
                                    <div class="text-sm text-gray-600 mt-1">
                                        {{ optional(optional($application->applicant)->user)->email ?? 'لا يوجد بريد' }}
                                    </div>
                                    @if(optional($application->applicant)->phone)
                                    <div class="text-sm text-gray-500 mt-1">
                                        📞 {{ $application->applicant->phone }}
                                    </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-gray-900 font-medium">
                                        {{ optional($application->job)->title ?? 'غير معروف' }}
                                    </div>
                                    <div class="text-sm text-gray-600 mt-1">
                                        {{ optional($application->job)->skills ?? 'لا توجد مهارات محددة' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $application->created_at->format('Y-m-d') }}
                                    <div class="text-xs text-gray-400">
                                        {{ $application->created_at->diffForHumans() }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($application->status == 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                        قيد المراجعة
                                    </span>
                                    @elseif($application->status == 'accepted')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        مقبول
                                    </span>
                                    @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                        مرفوض
                                    </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex gap-2">
                                        <!-- زر تحميل السيرة -->
                                        @if($application->cv)
                                        <a href="{{ asset('storage/' . $application->cv) }}" 
                                           target="_blank"
                                           class="inline-flex items-center text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition"
                                           title="تحميل السيرة الذاتية">
                                           <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                           </svg>
                                           <span class="mr-1 text-xs">سيرة</span>
                                        </a>
                                        @endif

                                        <!-- زر تغيير الحالة -->
                                        <div class="relative group">
                                            <button class="inline-flex items-center text-gray-600 hover:text-gray-900 bg-gray-50 hover:bg-gray-100 p-2 rounded-lg transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                                                </svg>
                                                <span class="mr-1 text-xs">تغيير</span>
                                            </button>
                                            <div class="absolute left-0 mt-1 hidden group-hover:block bg-white shadow-lg rounded-lg border z-10">
                                                <form method="POST" action="{{ route('employer.updateApplicationStatus', $application->id) }}" class="p-2">
                                                    @csrf
                                                    <input type="hidden" name="status" value="accepted">
                                                    <button type="submit" class="block w-full text-right text-green-600 hover:text-green-800 px-3 py-1 text-sm">قبول</button>
                                                </form>
                                                <form method="POST" action="{{ route('employer.updateApplicationStatus', $application->id) }}" class="p-2 border-t">
                                                    @csrf
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="block w-full text-right text-red-600 hover:text-red-800 px-3 py-1 text-sm">رفض</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>