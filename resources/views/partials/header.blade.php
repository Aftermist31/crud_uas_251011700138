<nav class="navbar navbar-expand-lg navbar-dark bg-forest shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}"
                alt="Logo RuangGerak"
                height="40"
                class="rounded me-2">
            RuangGerak
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('lapangan.index') }}">
                        Lapangan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('berita.index') }}">
                        Berita
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('galeri.index') }}">
                        Galeri
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('event.index') }}">
                        Event
                    </a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a class="btn btn-lime" href="{{ route('login') }}">Login</a>
                </li>

            </ul>
        </div>
    </div>
</nav>