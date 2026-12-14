@extends('layouts.public')
@section('title', $sarana->nama_sarana)
@section('content')
<div class="container py-4">
    <nav class="mb-3 small"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a> / <a href="{{ route('sarana.index') }}" class="text-decoration-none">Data Sarana</a> / {{ $sarana->nama_sarana }}</nav>
    <div class="row g-4">
        <div class="col-lg-6"><img src="{{ $sarana->gambar_url }}" class="img-fluid rounded-4 shadow-sm w-100" alt="{{ $sarana->nama_sarana }}"></div>
        <div class="col-lg-6">
            <span class="badge text-bg-{{ $sarana->badge_kondisi }} mb-2">{{ $sarana->kondisi }}</span>
            <h1 class="fw-bold">{{ $sarana->nama_sarana }}</h1>
            <p class="text-muted">{{ $sarana->keterangan ?: 'Belum ada keterangan.' }}</p>
            <table class="table table-borderless">
                <tr><th style="width:140px">ID Sarana</th><td>{{ $sarana->kode }}</td></tr>
                <tr><th>Jenis</th><td>{{ $sarana->jenis }}</td></tr>
                <tr><th>Kondisi</th><td>{{ $sarana->kondisi }}</td></tr>
                <tr><th>Lokasi</th><td>{{ $sarana->lokasi }}</td></tr>
                <tr><th>Jumlah</th><td>{{ $sarana->jumlah }} unit</td></tr>
            </table>
            <a href="{{ route('sarana.index') }}" class="btn btn-outline-brand"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>
    @if ($terkait->isNotEmpty())
        <h4 class="fw-bold mt-5 mb-3">Sarana {{ $sarana->jenis }} lainnya</h4>
        <div class="row g-4">@foreach ($terkait as $s)<div class="col-md-4">@include('public._kartu', ['s' => $s])</div>@endforeach</div>
    @endif
</div>
@endsection
