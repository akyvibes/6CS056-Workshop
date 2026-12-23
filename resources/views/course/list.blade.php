<x-layouts.app title="Courses">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="text-sm text-gray-500">Manage training institute courses</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-block px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 text-center">
            Create Course
        </a>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 sm:p-6">
        <div class="mb-4 max-w-md">
            <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..."
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm border-collapse">
                <thead class="bg-gray-100 text-gray-700 font-semibold border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap space-x-2">
                                <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:underline font-medium">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="text-amber-600 hover:underline font-medium">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            if (courseController) courseController.abort();
            courseController = new AbortController();

            try {
                const params = new URLSearchParams({ search });
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    signal: courseController.signal,
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) throw new Error(`Server error: ${response.status}`);
                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>`;
                    return;
                }
                courseResults.innerHTML = courses.map(course => buildTableRow(course)).join('');
            } catch (error) {
                if (error.name === 'AbortError') return;
                courseResults.innerHTML = `<tr><td colspan="7" class="px-4 py-6 text-center text-red-600">Failed to load courses.</td></tr>`;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">${course.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${course.name}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${course.duration} weeks</td>
                    <td class="px-4 py-3 whitespace-nowrap">${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${course.difficulty}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3 whitespace-nowrap space-x-2">
                        <a href="/courses/${course.id}" class="text-blue-600 hover:underline font-medium">View</a>
                        <a href="/courses/${course.id}/edit" class="text-amber-600 hover:underline font-medium">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
