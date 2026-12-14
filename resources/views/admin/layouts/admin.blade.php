<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Admin Sarana Kantin</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
<div class="admin-wrap">
    <aside class="sidebar">
        <div class="brand"><i class="bi bi-shop text-brand"></i> Kantin Al Hasra</div>
        <nav class="py-2">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{ route('admin.sarana.index') }}" class="{{ request()->routeIs('admin.sarana.index', 'admin.sarana.edit', 'admin.sarana.show') ? 'active' : '' }}"><i class="bi bi-table"></i> Data Sarana</a>
            <a href="{{ route('admin.sarana.create') }}" class="{{ request()->routeIs('admin.sarana.create') ? 'active' : '' }}"><i class="bi bi-plus-circle"></i> Tambah Sarana</a>
            <a href="{{ route('admin.sarana.laporan') }}" target="_blank"><i class="bi bi-file-earmark-pdf"></i> Laporan PDF</a>
            <a href="{{ route('home') }}" target="_blank"><i class="bi bi-globe"></i> Lihat Website</a>
        </nav>
    </aside>
    <div class="admin-main">
        <div class="topbar d-flex justify-content-between align-items-center">
            <strong>@yield('title')</strong>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small"><i class="bi bi-person-circle"></i> {{ session('admin_name') }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</button></form>
            </div>
        </div>
        <div class="p-3 p-lg-4">
            @include('partials.flash')
            @yield('content')
        </div>
    </div>
</div>
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/dataTables.bootstrap5.min.js') }}"></script>
@stack('scripts')
</body>
</html>
