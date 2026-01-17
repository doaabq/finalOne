<x-app-layout>
    <x-slot name="header">
        <div class="bg-blue-600 p-4 rounded-t-lg">
            <h2 class="font-bold text-2xl text-white">تعديل الوظيفة</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <div class="mb-6">
                        <a href="{{ route('employer.jobs') }}" 
                           class="text-blue-600 hover:text-blue-800 font-medium">
                            ← العودة إلى قائمة الوظائف
                        </a>
                    </div>

                    <form method="POST" action="{{ route('employer.updateJob', $job->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <label for="title" class="block mb-2 text-sm font-medium text-gray-900">
                                عنوان الوظيفة *
                            </label>
                            <input type="text" id="title" name="title" 
                                   value="{{ old('title', $job->title) }}"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                   required>
                            @error('title')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="description" class="block mb-2 text-sm font-medium text-gray-900">
                                وصف الوظيفة *
                            </label>
                            <textarea id="description" name="description" rows="6"
                                      class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                      required>{{ old('description', $job->description) }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="skills" class="block mb-2 text-sm font-medium text-gray-900">
                                المهارات المطلوبة *
                            </label>
                            <input type="text" id="skills" name="skills" 
                                   value="{{ old('skills', $job->skills) }}"
                                   placeholder="مثال: PHP, Laravel, MySQL"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                   required>
                            @error('skills')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
<div class="flex items-center justify-between mt-8">
    <div>
        <button type="submit" 
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-8 py-3 text-center shadow-lg hover:shadow-xl transition">
            💾 حفظ التعديلات
        </button>
        
        <a href="{{ route('employer.jobs') }}" 
           class="mr-4 text-gray-600 hover:text-gray-800 font-medium">
            إلغاء
        </a>
    </div>
    
    <button type="button" 
            onclick="confirmDelete()"
            class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-6 py-3 text-center">
        🗑️ حذف الوظيفة
    </button>
</div>

                    </form>

                    <!-- نموذج حذف مخفي -->
                    <form id="deleteForm" method="POST" 
                          action="{{ route('employer.destroyJob', $job->id) }}" 
                          class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    function confirmDelete() {
        if (confirm('هل أنت متأكد من حذف هذه الوظيفة؟ سيتم حذف جميع طلبات التقديم المرتبطة بها.')) {
            document.getElementById('deleteForm').submit();
        }
    }
    </script>
</x-app-layout>