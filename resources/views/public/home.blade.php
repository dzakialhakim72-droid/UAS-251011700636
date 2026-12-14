@extends('layouts.public')
@section('title', 'Beranda')
@section('content')
<section class="hero">
    <div class="container">
        <span class="badge text-bg-warning mb-3">Yayasan Al Hasra</span>
        <h1 class="display-4 fw-bold">Sarana &amp; Prasarana<br>Kantin Al Hasra</h1>
        <p class="lead col-lg-6">Pendataan perabot, peralatan dapur, pendingin, kebersihan, dan utilitas di kantin Mie Ayam dan Bakso Al Hasra, lengkap dengan kondisi dan lokasinya.</p>
        <a href="{{ route('sarana.index') }}" class="btn btn-brand btn-lg me-2"><i class="bi bi-grid"></i> Lihat Data Sarana</a>
        <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg">Tentang Kantin</a>
    </div>
</section>

<section class="container" style="margin-top:-3rem">
    <div class="row g-3">
        @foreach ([
            ['Jenis Sarana', $total, 'bi-box-seam', 'bg-warning-subtle text-warning-emphasis'],
            ['Total Unit', $unit, 'bi-stack', 'bg-primary-subtle text-primary-emphasis'],
            ['Kondisi Baik', $baik, 'bi-check2-circle', 'bg-success-subtle text-success-emphasis'],
            ['Perlu Perbaikan', $perbaikan, 'bi-tools', 'bg-danger-subtle text-danger-emphasis'],
        ] as [$label, $nilai, $ikon, $warna])
            <div class="col-6 col-lg-3">
                <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
                    <div class="icon {{ $warna }}"><i class="bi {{ $ikon }}"></i></div>
                    <div><div class="fs-3 fw-bold lh-1">{{ $nilai }}</div><div class="text-muted small">{{ $label }}</div></div>
                </div></div>
            </div>
        @endforeach
    </div>
</section>

<section class="container my-5">
    <h2 class="fw-bold mb-3">Kategori Sarana</h2>
    <div class="d-flex flex-wrap gap-2">
        @foreach ($jenisList as $j)
            <a href="{{ route('sarana.index', ['jenis' => $j->jenis]) }}" class="btn btn-outline-brand rounded-pill">{{ $j->jenis }} <span class="badge text-bg-warning">{{ $j->total }}</span></a>
        @endforeach
    </div>
</section>

<section class="container">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="fw-bold mb-0">Sarana Terbaru</h2>
        <a href="{{ route('sarana.index') }}" class="text-brand fw-semibold text-decoration-none">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @foreach ($terbaru as $s)
            <div class="col-md-6 col-lg-4">@include('public._kartu', ['s' => $s])</div>
        @endforeach
    </div>
</section>
@endsection
