<x-layouts.app title="Student Details">
    <div class="max-w-3xl mx-auto bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Student Details</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="text-base font-medium text-gray-900">{{ $student->id }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="text-base font-medium text-gray-900">{{ $student->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-base font-medium text-gray-900">{{ $student->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="text-base font-medium text-gray-900">{{ $student->phone }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Age</p>
                <p class="text-base font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Address</p>
                <p class="text-base font-medium text-gray-900">{{ $student->address }}</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-3 pt-4 border-t border-gray-200">
            <a href="{{ route('students.edit', $student) }}"
               class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                Edit Student
            </a>
            <a href="{{ route('students.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-200">
                Back to Students
            </a>
        </div>
    </div>
</x-layouts.app>
