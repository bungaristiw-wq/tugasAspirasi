<!DOCTYPE html>
<html>
<head>
    <title>Sistem Aspirasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root{
            --cream:#f8f4ee;
            --soft-brown:#e8dccb;
            --brown:#a0896f;
            --dark-brown:#7a5c3a;
        }

        body{
            background-color: var(--cream);
        }

        .navbar-custom{
            background-color: var(--soft-brown);
        }

        .navbar-brand{
            color: var(--dark-brown) !important;
            font-weight: 600;
        }

        .btn-logout{
            background-color: #d9a5a5;
            border: none;
            color: #5a3f26;
        }

        .btn-logout:hover{
            background-color: #c98c8c;
            color: white;
        }

        .form-control{
            border-radius: 10px;
            border: 1px solid #d7c7b3;
        }

        .form-control:focus{
            border-color: var(--brown);
            box-shadow: 0 0 0 0.15rem rgba(160,137,111,.25);
        }

        .card{
            border-radius: 16px;
        }

        .table th{
            background-color: var(--soft-brown);
            color: #5a3f26;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom px-4">
    <span class="navbar-brand">Sistem Aspirasi</span>

    <div class="ms-auto">
        @auth
        <form action="{{ route('logout') }}" method="POST" class="mb-0">
            @csrf
            <button class="btn btn-sm btn-logout">
                Logout
            </button>
        </form>
        @endauth
    </div>
</nav>

<div class="container mt-4 mb-5">
    @yield('content')
</div>

</body>
</html>
