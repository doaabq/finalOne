<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            طلبات التقديم الخاصة بي
        </h2>
    </x-slot>

    <div class="p-6 bg-white shadow rounded-lg">
        <div class="mb-6">
            <a href="{{ route('applicant.dashboard') }}" 
               class="text-blue-600 hover:text-blue-800 font-medium">
                ← العودة للوحة التحكم
            </a>
        </div>

        @if($applications->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-3 px-4 text-right text-sm font-semibold text-gray-700 border-b">#</th>
                        <th class="py-3 px-4 text-right text-sm font-semibold text-gray-700 border-b">الوظيفة</th>
                        <th class="py-3 px-4 text-right text-sm font-semibold text-gray-700 border-b">الشركة</th>
                        <th class="py-3 px-4 text-right text-sm font-semibold text-gray-700 border-b">تاريخ التقديم</th>
                        <th class="py-3 px-4 text-right text-sm font-semibold text-gray-700 border-b">الحالة</th>
                        <th class="py-3 px-4 text-right text-sm font-semibold text-gray-700 border-b">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $application)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3 px-4 border-b">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4 border-b font-medium text-gray-800">
                            {{ $application->job->title ?? 'غير معروف' }}
                        </td>
                        <td class="py-3 px-4 border-b">
                            {{ optional($application->job->employer->user)->name ?? 'غير معروف' }}
                        </td>
                        <td class="py-3 px-4 border-b text-gray-600 text-sm">
                            {{ $application->created_at->format('Y-m-d') }}
                        </td>
                        <td class="py-3 px-4 border-b">
                            <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-3 py-1 rounded-full">
                                {{ $application->status ?? 'قيد المراجعة' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 border-b">
                            <form method="POST" action="{{ route('applicant.destroyApplication', $application->id) }}" 
                                  class="inline" onsubmit="return confirm('هل تريد سحب طلب التقديم؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm">
                                    🗑️ سحب الطلب
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-8 text-gray-500">
            <p class="mb-4">لم تقم بالتقديم على أي وظيفة حتى الآن.</p>
            <a href="{{ route('applicant.jobs') }}" 
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                تصفح الوظائف المتاحة
            </a>
        </div>
        @endif
    </div>
</x-app-layout>