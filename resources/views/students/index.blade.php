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
