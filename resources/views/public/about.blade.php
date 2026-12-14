@extends('layouts.public')
@section('title', 'Tentang')
@section('content')
<div class="container py-5">
    <div class="row g-4 align-items-center">
        <div class="col-lg-6"><img src="{{ asset('images/kedai.jpg') }}" class="img-fluid rounded-4 shadow-sm" alt="Kedai Al Hasra"></div>
        <div class="col-lg-6">
            <h1 class="fw-bold">Tentang Kantin Al Hasra</h1>
            <p>Kantin yayasan Al Hasra menyajikan Mie Ayam dan Bakso untuk warga sekitar. Aplikasi ini dibuat untuk mendata sarana dan prasarana yang dipakai setiap hari, mulai dari meja dan kursi sampai kompor, freezer, dan perlengkapan kebersihan.</p>
            <ul>
                <li>Pendataan jenis, kondisi, lokasi, dan jumlah unit sarana.</li>
                <li>Pencarian dan penyaringan data untuk pengunjung.</li>
                <li>Pengelolaan data dan laporan PDF untuk pengelola setelah login.</li>
            </ul>
            <a href="{{ route('sarana.index') }}" class="btn btn-brand">Lihat Data Sarana</a>
        </div>
    </div>
</div>
@endsection
