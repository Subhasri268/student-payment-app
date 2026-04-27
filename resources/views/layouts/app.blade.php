<!DOCTYPE html>
<html>
<head>
    <title>Student App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/courses">Student App</a>

        <div class="ms-auto">
            @auth
                <a href="/courses" class="btn btn-light">Courses</a>
                <a href="/home" class="btn btn-light">Dashboard</a>

                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-danger">Logout</button>
                </form>
            @else
                <a href="/login" class="btn btn-success">Login</a>
                <a href="/register" class="btn btn-primary">Register</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>