
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Training Institute')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body>


<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">

        <a class="navbar-brand" href="/">
            Training Institute
        </a>

        <div class="navbar-nav ms-auto">

            @guest
                <a class="nav-link" href="{{ url('/register') }}">
                    Register
                </a>

                <a class="nav-link" href="{{ route('login') }}">
                    Login
                </a>
            @endguest

            @auth
                <a class="nav-link" href="{{ route('courses.index') }}">
                    Courses
                </a>

                <a class="nav-link" href="{{ route('students.index') }}">
                    Students
                </a>

                <form action="{{ url('/logout') }}" method="POST" class="d-flex">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>