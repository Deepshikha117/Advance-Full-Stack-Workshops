<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search and manage the courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-green-700">Create Course</a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="block text-sm font-medium text-gray-700">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 sm:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                @can('manage-course', $course)
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    </div>
                                @endcan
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
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        let searchTimeout;           // holds the debounce timer
        let searchController = null; // holds the AbortController of the latest request

        // Turns special characters into safe text so data can't inject HTML
        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // Shows a single message row (used for "no results" and errors)
        function showMessage(message) {
            courseResults.innerHTML = `<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">${escapeHtml(message)}</td></tr>`;
        }

        async function searchCourses(search) {
            // Abort the previous request if it is still running
            if (searchController) {
                searchController.abort();
            }
            searchController = new AbortController();

            // Builds "search=laravel" and encodes special characters safely
            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: searchController.signal,
                });

                // fetch() does NOT throw on 404/500, so we check manually
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    showMessage('No courses found.');
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                // A cancelled request is intentional, not an error
                if (error.name === 'AbortError') {
                    return;
                }
                console.error(error);
                showMessage('Something went wrong while searching. Please try again.');
            }
        }

        // Debounce: wait 300ms after the user stops typing
        searchInput.addEventListener('input', function () {
            const value = this.value.trim();
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(value), 300);
        });

        function buildTableRow(course) {
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
            const active = Number(course.is_active) ? 'Yes' : 'No';

            return `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-gray-500">${course.id}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${fee}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${active}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="/courses/${course.id}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                            <a href="/courses/${course.id}/edit" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                            <form action="/courses/${course.id}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="inline-block cursor-pointer rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>