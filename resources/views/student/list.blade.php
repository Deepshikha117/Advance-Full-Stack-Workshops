<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">Next</button>
    </div>
    <script>
    const studentSearch = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const studentPrevious = document.querySelector('#student-previous');
    const studentNext = document.querySelector('#student-next');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Pagination state (declared ONCE; the PDF declares studentController twice)
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    // Turns special characters into safe text so data can't inject HTML
    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Builds the <tr> rows. Always RETURNS a string.
    // (The PDF's version had a bare `return;` that returned undefined.)
    function renderStudents(data) {
        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            `;
        }

        let studentTableRows = '';

        data.students.forEach(student => {
            studentTableRows += `
                <tr>
                    <td>${student.id}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inlineform"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    // Enables/disables the buttons and updates "Page X"
    function updateStudentPagination(currentPage, lastPage) {
        studentPrevious.disabled = currentPage <= 1;
        studentNext.disabled = currentPage >= lastPage;   // >= is safer than ===
        document.querySelector('#student-page').textContent = `Page ${currentPage}`;
    }

    async function loadStudents(page = 1) {
        // Cancel the previous request if it is still running
        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();

        // Build ?search=...&page=...
        const params = new URLSearchParams({
            search: studentSearch.value.trim(),
            page: page,
        });

        try {
            const response = await fetch(`/students/data?${params}`, {
                headers: { 'Accept': 'application/json' },
                signal: studentController.signal,
            });

            // fetch() does NOT throw on 404/500, so we check manually
            if (!response.ok) {
                throw new Error(`Server responded with status ${response.status}`);
            }

            const data = await response.json();

            studentTableBody.innerHTML = renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            // A cancelled request is intentional, not an error
            if (error.name === 'AbortError') {
                return;
            }
            console.error(error);
            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5">Something went wrong while loading students. Please try again.</td>
                </tr>
            `;
        }
    }

    // Initial load (the page itself contains no student rows)
    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    // Next button
    studentNext.addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    // Previous button
    studentPrevious.addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    // Debounced search: always starts from page 1
    studentSearch.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
    });
</script>
</x-layouts.app>