@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1>Students</h1>

<a href="{{ route('students.create') }}">Create Student</a>

<br><br>

@if($students->count())

    @foreach($students as $student)

        <p>
            <strong>Name:</strong> {{ $student->name }}
        </p>

        <p>
            <strong>Email:</strong> {{ $student->email }}
        </p>

        <p>
            <strong>Phone:</strong> {{ $student->phone }}
        </p>

        <a href="{{ route('students.show', $student) }}">
            View
        </a>

        |

        <a href="{{ route('students.edit', $student) }}">
            Edit
        </a>

        |

        <form
            action="{{ route('students.destroy', $student) }}"
            method="POST"
            style="display:inline;"
        >
            @csrf
            @method('DELETE')

            <button type="submit">Delete</button>
        </form>

        <hr>

    @endforeach

@else

    <p>No students found.</p>

@endif

@endsection