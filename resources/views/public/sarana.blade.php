@extends('layouts.public')
@section('title', 'Data Sarana')
@section('content')
<div class="bg-cream py-4 border-bottom">
    <div class="container"><h1 class="fw-bold mb-1">Data Sarana &amp; Prasarana</h1><p class="text-muted mb-0">Cari dan saring sarana kantin berdasarkan nama, jenis, atau kondisi.</p></div>
</div>
<div class="container py-4">
    <form method="GET" class="row g-2 mb-4">
        <div class="col-lg-5"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau lokasi sarana..."></div>
        <div class="col-6 col-lg-2">
            <select name="jenis" class="form-select"><option value="">Semua jenis</option>
                @foreach ($jenisList as $j)<option value="{{ $j }}" @selected(request('jenis') === $j)>{{ $j }}</option>@endforeach</select>
        </div>
        <div class="col-6 col-lg-2">
            <select name="kondisi" class="form-select"><option value="">Semua kondisi</option>
                @foreach ($kondisiList as $k)<option value="{{ $k }}" @selected(request('kondisi') === $k)>{{ $k }}</option>@endforeach</select>
        </div>
        <div class="col-lg-3 d-flex gap-2">
            <button class="btn btn-brand flex-fill"><i class="bi bi-search"></i> Cari</button>
            <a href="{{ route('sarana.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <p class="text-muted small">Menampilkan {{ $sarana->firstItem() ?? 0 }}&ndash;{{ $sarana->lastItem() ?? 0 }} dari {{ $sarana->total() }} data</p>

    <div class="row g-4">
        @forelse ($sarana as $s)
            <div class="col-md-6 col-lg-4">@include('public._kartu', ['s' => $s])</div>
        @empty
            <div class="col-12"><div class="alert alert-warning">Tidak ada sarana yang cocok dengan pencarian.</div></div>
        @endforelse
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $sarana->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
