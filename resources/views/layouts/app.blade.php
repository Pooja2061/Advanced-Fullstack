<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 flex flex-col">

    <nav class="bg-gray-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col sm:flex-row justify-between items-center gap-3">

            <h1 class="text-xl font-bold">
                Training Institute
            </h1>

            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('students.index') }}"
                   class="hover:text-blue-300 transition">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="hover:text-blue-300 transition">
                    Courses
                </a>

                @auth
                    <span class="text-gray-300 text-sm">
                        Welcome, {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 px-3 py-2 rounded-md text-sm">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </nav>

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 py-6 sm:py-8">

        @if(session('success'))
            <div class="mb-5 p-4 rounded-md border border-green-200 bg-green-100 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="bg-white border-t border-gray-200 text-gray-500 text-center py-4">
        <p class="text-sm">
            &copy; {{ date('Y') }} Training Institute. All rights reserved.
        </p>
    </footer>

</body>
</html>
