<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        @can('manage-course', $course)
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            <a href="{{ route('courses.edit', $course) }}">Edit</a>
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    let searchTimeout;          // holds the debounce timer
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
        courseResults.innerHTML = `<tr><td colspan="7">${escapeHtml(message)}</td></tr>`;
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
            <tr>
                <td>${course.id}</td>
                <td>${escapeHtml(course.name)}</td>
                <td>${escapeHtml(course.duration)} weeks</td>
                <td>${fee}</td>
                <td>${escapeHtml(course.difficulty)}</td>
                <td>${active}</td>
                <td>
                    <a href="/courses/${course.id}">View</a>
                    <a href="/courses/${course.id}/edit">Edit</a>
                    <form action="/courses/${course.id}" method="POST" class="inlineform"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }
</script>
</x-layouts.app>