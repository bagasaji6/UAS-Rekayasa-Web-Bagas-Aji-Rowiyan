<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Museum Nusantara')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body-class')">
    <nav class="navbar navbar-expand-lg navbar-dark museum-navbar fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="brand-mark">M</span>
                <span>
                    <strong>Museum Nusantara</strong>
                    <small class="d-block">Warisan untuk generasi</small>
                </span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#koleksi">Koleksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('koleksi.index') }}">Kelola Data</a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-outline-light btn-sm ms-lg-2">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="btn btn-gold btn-sm ms-lg-2" href="{{ route('login') }}">Admin</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="museum-footer">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-5">
                    <h3 class="footer-brand">Museum Nusantara</h3>
                    <p class="text-white-50">Menjaga jejak budaya Indonesia agar terus hidup dan dikenal oleh generasi mendatang.</p>
                </div>
                <div class="col-lg-3">
                    <h6>Jelajahi</h6>
                    <a href="{{ route('home') }}#koleksi">Koleksi Museum</a>
                    <a href="{{ route('home') }}#tentang">Tentang Kami</a>
                </div>
                <div class="col-lg-4">
                    <h6>Informasi</h6>
                    <p class="text-white-50 mb-1">Buka: Selasa–Minggu</p>
                    <p class="text-white-50">08.00–16.00 WIB</p>
                </div>
            </div>
            <div class="footer-bottom">© {{ date('Y') }} Museum Nusantara. Tugas UAS Rekayasa Web.</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
