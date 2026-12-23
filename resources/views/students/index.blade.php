@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Students</h1>

            @auth
                <p class="text-sm text-gray-600 mt-1">
                    Welcome, {{ Auth::user()->name }}
                </p>
            @endauth
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-block text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            Add Student
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6">

        <h2 class="text-lg font-semibold text-gray-800 mb-4">
            All Students
        </h2>

        <div class="mb-5">
            <label for="student-search"
                   class="block text-sm font-medium text-gray-700 mb-2">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search by name or email..."
                class="w-full sm:max-w-md border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Responsive table -->
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[650px] text-sm text-left text-gray-700">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center">
                            Loading students...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div id="student-pagination"
             class="flex flex-wrap items-center justify-between gap-3 mt-5">

            <button
                type="button"
                id="student-previous"
                disabled
                class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 disabled:opacity-50">
                Previous
            </button>

            <span id="student-page" class="text-sm text-gray-600">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                disabled
                class="px-4 py-2 rounded-lg bg-blue-600 text-white disabled:opacity-50">
                Next
            </button>
        </div>

    </div>
</div>

<script>
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout = null;

async function loadStudents(page = 1) {

    if (studentController) {
        studentController.abort();
    }

    studentController = new AbortController();

    const search = document.querySelector('#student-search').value;

    const params = new URLSearchParams({
        search: search,
        page: page
    });

    try {
        const response = await fetch(
            `{{ route('students.data') }}?${params}`,
            {
                signal: studentController.signal,
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        if (!response.ok) {
            throw new Error('Failed to load students.');
        }

        const data = await response.json();

        document.querySelector('#student-table-body').innerHTML =
            renderStudents(data);

        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;

        updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        );

    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }

        console.error(error);

        document.querySelector('#student-table-body').innerHTML =
            '<tr><td colspan="5" class="px-4 py-4">Unable to load students. Please try again.</td></tr>';
    }
}

function renderStudents(data) {

    if (data.students.length === 0) {
        return '<tr><td colspan="5" class="px-4 py-4">No students found.</td></tr>';
    }

    let rows = '';

    data.students.forEach(student => {

        rows += `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">${student.id}</td>
                <td class="px-4 py-3">${student.name}</td>
                <td class="px-4 py-3">${student.email}</td>
                <td class="px-4 py-3">${student.phone ?? ''}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    <a href="/students/${student.id}" class="text-blue-600 hover:underline mr-2">View</a>
                    <a href="/students/${student.id}/edit" class="text-green-600 hover:underline">Edit</a>
                </td>
            </tr>
        `;
    });

    return rows;
}

function updateStudentPagination(current, last) {

    document.querySelector('#student-previous').disabled =
        current === 1;

    document.querySelector('#student-next').disabled =
        current >= last;

    document.querySelector('#student-page').textContent =
        `Page ${current} of ${last}`;
}

document.querySelector('#student-next').addEventListener('click', function () {

    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }

});

document.querySelector('#student-previous').addEventListener('click', function () {

    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }

});

document.querySelector('#student-search').addEventListener('input', function () {

    clearTimeout(studentSearchTimeout);

    studentSearchTimeout = setTimeout(() => {
        loadStudents(1);
    }, 300);

});

document.addEventListener('DOMContentLoaded', function () {
    loadStudents(1);
});
</script>

@endsection
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1>Students</h1>

@auth
    <p>Welcome, {{ Auth::user()->name }}</p>
@endauth

<a href="{{ route('students.create') }}">Add Student</a>

<hr>

<h2>All Students</h2>

<div>
    <label for="student-search">Search Students</label>
    <input
        type="search"
        id="student-search"
        placeholder="Search by name or email..."
    >
</div>

<br>

<table border="1" cellpadding="8">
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
        <tr>
            <td colspan="5">Loading students...</td>
        </tr>
    </tbody>
</table>

<br>

<div id="student-pagination">
    <button type="button" id="student-previous" disabled>
        Previous
    </button>

    <span id="student-page">Page 1</span>

    <button type="button" id="student-next" disabled>
        Next
    </button>
</div>

<script>
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout = null;

async function loadStudents(page = 1) {

    if (studentController) {
        studentController.abort();
    }

    studentController = new AbortController();

    const search = document.querySelector('#student-search').value;

    const params = new URLSearchParams({
        search: search,
        page: page
    });

    try {
        const response = await fetch(
            `{{ route('students.data') }}?${params}`,
            {
                signal: studentController.signal,
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        if (!response.ok) {
            throw new Error('Failed to load students.');
        }

        const data = await response.json();

        document.querySelector('#student-table-body').innerHTML =
            renderStudents(data);

        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;

        updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        );

    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }

        console.error(error);

        document.querySelector('#student-table-body').innerHTML =
            '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
    }
}

function renderStudents(data) {

    if (data.students.length === 0) {
        return '<tr><td colspan="5">No students found.</td></tr>';
    }

    let rows = '';

    data.students.forEach(student => {

        rows += `
            <tr>
                <td>${student.id}</td>
                <td>${student.name}</td>
                <td>${student.email}</td>
                <td>${student.phone}</td>
                <td>
                    <a href="/students/${student.id}">View</a>
                    <a href="/students/${student.id}/edit">Edit</a>
                </td>
            </tr>
        `;
    });

    return rows;
}

function updateStudentPagination(current, last) {

    document.querySelector('#student-previous').disabled =
        current === 1;

    document.querySelector('#student-next').disabled =
        current >= last;

    document.querySelector('#student-page').textContent =
        `Page ${current} of ${last}`;
}

document.querySelector('#student-next').addEventListener('click', function () {

    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }

});

document.querySelector('#student-previous').addEventListener('click', function () {

    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }

});

document.querySelector('#student-search').addEventListener('input', function () {

    clearTimeout(studentSearchTimeout);

    studentSearchTimeout = setTimeout(() => {
        loadStudents(1);
    }, 300);

});

document.addEventListener('DOMContentLoaded', function () {
    loadStudents(1);
});
</script>

@endsection
