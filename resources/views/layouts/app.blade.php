<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RuangGerak')</title>

    <link rel="stylesheet"
        href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">

    <style>
        body {
            background-color: #f7f7ef;
            color: #202820;
        }

        .bg-forest {
            background-color: #183f32;
        }

        .text-forest {
            color: #183f32;
        }

        .btn-forest {
            background-color: #183f32;
            color: white;
        }

        .btn-forest:hover {
            background-color: #295744;
            color: white;
        }

        .btn-lime {
            background-color: #d5f99a;
            color: #183f32;
        }

        .btn-lime:hover {
            background-color: #c4e98a;
            color: #183f32;
        }

        .card-img-top {
            height: 150px;
            object-fit: cover;
        }

        .hero-image {
            width: 100%;
            height: 320px;
            object-fit: cover;
        }

        .card {
            border-radius: 10px;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <header>
        @include('partials.header')
    </header>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}">
    </script>

    @yield('scripts')

</body>
</html>