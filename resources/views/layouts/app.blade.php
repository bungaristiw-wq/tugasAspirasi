<!DOCTYPE html>
<html>
<head>
    <title>Sistem Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Sistem Aspirasi</span>

    @auth
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-danger btn-sm">Logout</button>
    </form>
    @endauth
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
