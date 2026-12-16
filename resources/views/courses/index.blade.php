<h1>Courses</h1>

@auth
    <p>Welcome, {{ Auth::user()->name }}</p>

    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endauth

<a href="{{ route('courses.create') }}">Create Course</a>

<hr>

<h2>All Courses</h2>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<div class="form-group">
    <label for="course-search">Search Courses</label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
    >
</div>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="course-results">
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }}</td>
                <td>Rs. {{ number_format($course->fee, 2) }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>
                    <a href="/courses/{{ $course->id }}">View</a>

                    <a href="/courses/{{ $course->id }}/edit">Edit</a>

                    <form action="/courses/{{ $course->id }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;
    let courseController = null;

    async function searchCourses(search) {

        // Cancel the previous request
        if (courseController) {
            courseController.abort();
        }

        // Create a new controller
        courseController = new AbortController();

        const params = new URLSearchParams({
            search: search
        });

        const url = `{{ route('courses.search') }}?${params.toString()}`;

        try {
            const response = await fetch(url, {
                signal: courseController.signal,
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Failed to fetch courses.');
            }

            const courses = await response.json();

            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="6">No courses found.</td>
                    </tr>
                `;
                return;
            }

            courseResults.innerHTML = '';

            courses.forEach(course => {
                courseResults.innerHTML += buildTableRow(course);
            });

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            courseResults.innerHTML = `
                <tr>
                    <td colspan="6">Unable to load courses. Please try again.</td>
                </tr>
            `;
        }
    }

    function buildTableRow(course) {

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        return `
            <tr>
                <td>${course.id}</td>
                <td>${course.name}</td>
                <td>${course.duration}</td>
                <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                <td>${course.difficulty}</td>
                <td>
                    <a href="/courses/${course.id}">View</a>
                    <a href="/courses/${course.id}/edit">Edit</a>

                    <form action="/courses/${course.id}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">

                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }

    // Debounced search
    searchInput.addEventListener('input', function() {

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            searchCourses(this.value);
        }, 300);

    });
</script>
