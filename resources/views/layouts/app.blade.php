<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Training Institute')</title>

   <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

    <nav>
        <a href="{{ route('students.index') }}">Students</a> |
        <a href="{{ route('courses.index') }}">Courses</a>
        
    </nav>

    <hr>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @yield('content')

</body>
</html>
