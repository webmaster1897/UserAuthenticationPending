<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="#">
            Laravel App
        </a>


        <div>
            @auth

                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    Dashboard
                </a>


                @if(auth()->user()->role == 'admin')
                <a href="{{ route('admin.users') }}" class="btn btn-warning">
                    Admin
                </a>
                @endif


                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf

                    <button class="btn btn-danger">
                        Logout
                    </button>

                </form>

            @else

                <a href="{{ route('login') }}" class="btn btn-success">
                    Login
                </a>

                <a href="{{ route('register') }}" class="btn btn-info">
                    Register
                </a>

            @endauth

        </div>

    </div>
</nav>



<div class="container mt-5">

    @yield('content')

</div>



</body>
</html>