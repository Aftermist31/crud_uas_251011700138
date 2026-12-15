<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin RuangGerak')</title>

    <link rel="stylesheet"
        href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
        href="https://cdn.datatables.net/2.3.8/css/dataTables.css">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar-admin {
            background-color: #183f32;
        }

        .sidebar {
            width: 230px;
            position: fixed;
            top: 65px;
            bottom: 0;
            background-color: #183f32;
            color: white;
            overflow-y: auto;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #295744;
        }

        .sidebar-title {
            background-color: #d5f99a;
            color: #183f32;
        }

        .content {
            margin-top: 75px;
            margin-left: 230px;
            padding: 20px;
        }

        .card {
            border: 0;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: static;
                width: 100%;
                margin-top: 65px;
            }

            .content {
                margin-left: 0;
                margin-top: 0;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark navbar-admin fixed-top px-3">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}"
                alt="Logo" height="40" class="rounded me-2">
            RuangGerak
        </a>

        <div class="dropdown">
            <button class="btn btn-outline-light dropdown-toggle"
                data-bs-toggle="dropdown">
                {{ Auth::user()->name }}
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('home') }}">
                        Lihat Website
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <div class="sidebar shadow-sm">

        <h5 class="sidebar-title text-center py-3 mb-0">
            Admin Menu
        </h5>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>

        <a href="{{ route('lapangans.index') }}">Data Lapangan</a>

        <a href="{{ route('beritas.index') }}">Data Berita</a>

        <a href="{{ route('galeris.index') }}">Data Galeri</a>

        <a href="{{ route('events.index') }}">Data Event</a>

    </div>

    <div class="content">

        @yield('content')

        <footer class="bg-white text-center border-top py-3 mt-5">
            <small>
                &copy; {{ date('Y') }} RuangGerak.
                All rights reserved.
            </small>
        </footer>

    </div>

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}">
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>

    @yield('scripts')

</body>
</html>