<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - RuangGerak</title>

    <link rel="stylesheet"
        href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">

    <style>
        body {
            background-image: linear-gradient(
                rgba(0, 0, 0, 0.5),
                rgba(0, 0, 0, 0.5)
            ), url('{{ asset("images/bg-login.jpg") }}');

            background-size: cover;
            background-position: center;
            min-height: 100vh;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 400px;
            border: 0;
            border-radius: 15px;
            overflow: hidden;
        }

        .card-header {
            background-color: #183f32;
            color: white;
        }
    </style>
</head>

<body>
<a href="{{ route('home') }}"
    class="btn btn-light rounded-circle position-fixed shadow-sm"
    style="top: 20px; left: 20px; width: 45px; height: 45px; font-size: 22px; z-index: 1000;"
    title="Kembali ke Home"
    aria-label="Kembali ke Home">
    &larr;
</a>
<div class="login-wrapper">

    <div class="card shadow">

        <div class="card-header text-center py-4">

            <img src="{{ asset('images/logo.png') }}"
                alt="Logo" height="60" class="rounded mb-2">

            <h4 class="mb-1">RuangGerak</h4>
            <small>Admin Login</small>

        </div>

        <div class="card-body p-4">

            @if ($errors->any())

                <div class="alert alert-danger">

                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach

                </div>

            @endif

            <form method="POST" action="{{ route('admin.login') }}">

                @csrf

                <div class="mb-3">

                    <label class="form-label">Username</label>

                    <input type="text" name="username"
                        class="form-control"
                        value="{{ old('username') }}"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Password</label>

                    <input type="password" name="password"
                        class="form-control" required>

                </div>

                <button type="submit"
                    class="btn btn-success w-100 fw-bold">
                    Login
                </button>

            </form>

            <div class="text-center text-muted border-top mt-4 pt-3">

                <small>
                    Demo Login<br>
                    Username: admin<br>
                    Password: password
                </small>

            </div>
        </div>
    </div>
</div>

</body>
</html>