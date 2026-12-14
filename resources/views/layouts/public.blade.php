<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | Sarana Kantin Al Hasra</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-public sticky-top" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-shop text-brand"></i> Kantin Al Hasra</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('sarana.*') ? 'active' : '' }}" href="{{ route('sarana.index') }}">Data Sarana</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a></li>
                <li class="nav-item ms-lg-2">
                    @if (session()->has('admin_id'))
                        <a class="btn btn-brand btn-sm" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    @else
                        <a class="btn btn-brand btn-sm" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Login Admin</a>
                    @endif
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>@yield('content')</main>

<footer class="footer py-4 mt-5">
    <div class="container d-flex flex-wrap justify-content-between gap-2 small">
        <span>&copy; {{ date('Y') }} Kantin Yayasan Al Hasra. Mie Ayam dan Bakso Al Hasra.</span>
        <span>UAS Rekayasa Web &ndash; Sistem Informasi UNPAM</span>
    </div>
</footer>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
