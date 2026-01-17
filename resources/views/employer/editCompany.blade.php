<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 rounded-t-lg shadow">
            <h2 class="font-extrabold text-3xl text-white">تعديل معلومات الشركة</h2>
        </div>
    </x-slot>

    <div class="mt-6 max-w-3xl mx-auto px-4">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="mb-6">
                <a href="{{ route('employer.dashboard') }}" 
                   class="text-blue-600 hover:text-blue-800 font-medium">
                    ← العودة للوحة التحكم
                </a>
            </div>

            <form method="POST" action="{{ route('employer.updateCompany') }}">
                @csrf
                
                <div class="mb-6">
                    <label for="company_name" class="block mb-2 text-sm font-medium text-gray-900">
                        اسم الشركة *
                    </label>
                    <input type="text" id="company_name" name="company_name" 
                           value="{{ old('company_name', $employer->company_name) }}"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3"
                           required>
                </div>

                <div class="mb-6">
                    <label for="company_description" class="block mb-2 text-sm font-medium text-gray-900">
                        وصف الشركة
                    </label>
                    <textarea id="company_description" name="company_description" rows="5"
                              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3"
                              placeholder="أدخل وصفاً مختصراً لشركتك ونشاطها...">{{ old('company_description', $employer->company_description) }}</textarea>
                    <p class="mt-1 text-sm text-gray-500">سيظهر هذا الوصف في لوحة التحكم</p>
                </div>

                <div class="mb-6">
                    <label for="location" class="block mb-2 text-sm font-medium text-gray-900">
                        الموقع
                    </label>
                    <input type="text" id="location" name="location" 
                           value="{{ old('location', $employer->location) }}"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3"
                           placeholder="مثال: الرياض، المملكة العربية السعودية">
                </div>

                <div class="flex justify-between items-center">
                    <button type="submit" 
                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-8 py-3">
                        💾 حفظ التغييرات
                    </button>
                    
                    <a href="{{ route('employer.dashboard') }}" 
                       class="text-gray-600 hover:text-gray-800 font-medium">
                        إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>