<x-layouts.app title="Edit Course">
    <div class="w-full max-w-2xl mx-auto bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            @include('course._form')

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 cursor-pointer">
                    Update Course
                </button>
                <a href="{{ route('courses.show', $course) }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-200 text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
