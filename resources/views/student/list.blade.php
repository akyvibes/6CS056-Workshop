<x-layouts.app title="Students">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="text-sm text-gray-500">Manage training institute students</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-block px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 text-center">
            Create Student
        </a>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 sm:p-6">
        <div class="mb-4 max-w-md">
            <label for="student-search" class="block text-sm font-medium text-gray-700 mb-1">Search Students</label>
            <input type="search" id="student-search" placeholder="Search students..."
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm border-collapse">
                <thead class="bg-gray-100 text-gray-700 font-semibold border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="mt-4 pt-4 border-t border-gray-200 flex items-center justify-between">
            <button type="button" id="student-previous" disabled
                    class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-200 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                Previous
            </button>
            <span id="student-page" class="text-sm font-medium text-gray-700">Page 1</span>
            <button type="button" id="student-next"
                    class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-200 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                Next
            </button>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        async function loadStudents(page = 1) {
            if (studentController) studentController.abort();
            studentController = new AbortController();

            const params = new URLSearchParams({
                search: studentSearchInput.value,
                page: page
            });

            try {
                const response = await fetch(`/students/data?${params.toString()}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) throw new Error(`Server error: ${response.status}`);
                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') return;
                studentTableBody.innerHTML = `<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Failed to load students.</td></tr>`;
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>`;
            }

            return data.students.map(student => `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">${student.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${student.name}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${student.email}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${student.phone ?? ''}</td>
                    <td class="px-4 py-3 whitespace-nowrap space-x-2">
                        <a href="/students/${student.id}" class="text-blue-600 hover:underline font-medium">View</a>
                        <a href="/students/${student.id}/edit" class="text-amber-600 hover:underline font-medium">Edit</a>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(current, last) {
            document.querySelector('#student-previous').disabled = current === 1;
            document.querySelector('#student-next').disabled = current === last;
            document.querySelector('#student-page').textContent = `Page ${current}`;
        }

        document.addEventListener('DOMContentLoaded', () => loadStudents(1));
        document.querySelector('#student-next').addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
        });
        document.querySelector('#student-previous').addEventListener('click', () => {
            if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
        });
        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
</x-layouts.app>
