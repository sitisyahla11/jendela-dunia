<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Jendela Dunia - Perpustakaan Digital')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon: #6B0F1A;
            --maroon-dark: #4A0810;
            --cream: #FAF6F0;
            --cream-soft: #F3ECE1;
            --cream-border: #E5D9C7;
        }
        body {
            background-color: var(--cream);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #2B2623;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        h1, h2, h3, h4, .brand-title {
            font-family: 'Playfair Display', serif;
        }
        .navbar-maroon {
            background-color: var(--maroon);
            border-bottom: 3px solid #D4AF37;
        }
        .btn-maroon {
            background-color: var(--maroon);
            color: #FFFFFF;
            border: 1px solid var(--maroon);
        }
        .btn-maroon:hover {
            background-color: var(--maroon-dark);
            color: #FFFFFF;
        }
        .btn-outline-maroon {
            color: var(--maroon);
            border: 1px solid var(--maroon);
            background-color: #FFFFFF;
        }
        .btn-outline-maroon:hover {
            background-color: var(--maroon);
            color: #FFFFFF;
        }
        .card-luxury {
            background-color: #FFFFFF;
            border: 1px solid var(--cream-border);
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(107, 15, 26, 0.06);
        }
        .table-maroon thead {
            background-color: var(--maroon);
            color: #FFFFFF;
        }
        .badge-maroon {
            background-color: var(--maroon);
            color: #FFFFFF;
        }
        footer {
            margin-top: auto;
            background-color: #FFFFFF;
            border-top: 1px solid var(--cream-border);
        }
        @media print {
            .no-print { display: none !important; }
            body { background-color: #FFFFFF !important; }
            .card-luxury { box-shadow: none !important; border: 1px solid #ccc !important; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-maroon py-3 no-print">
        <div class="container">
            <a class="navbar-brand brand-title fs-4 fw-bold" href="{{ route('home') }}">
                Jendela Dunia
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('home') }}">Katalog Buku</a>
                    </li>
                    @auth
                        @if(auth()->user()->role === 'user')
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('user.riwayat') }}">Riwayat & Ulasan</a>
                            </li>
                        @elseif(auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                            </li>
                        @elseif(auth()->user()->role === 'petugas')
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('petugas.dashboard') }}">Dashboard Petugas</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-light text-dark btn-sm px-3 fw-semibold">Daftar</a>
                    @else
                        <span class="text-white small me-2">
                            {{ auth()->user()->nama_lengkap }} ({{ ucfirst(auth()->user()->role) }})
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="py-3 text-center text-muted small no-print">
        <div class="container">
            &copy; {{ date('Y') }} Perpustakaan Digital <strong>Jendela Dunia</strong>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>