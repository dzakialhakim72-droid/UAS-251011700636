@extends('admin.layouts.admin')
@section('title', 'Detail Sarana')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body p-4"><div class="row g-4">
    <div class="col-md-5"><img src="{{ $sarana->gambar_url }}" class="img-fluid rounded-3 w-100" alt="{{ $sarana->nama_sarana }}"></div>
    <div class="col-md-7">
        <h3 class="fw-bold">{{ $sarana->nama_sarana }}</h3>
        <table class="table">
            <tr><th style="width:150px">ID Sarana</th><td>{{ $sarana->kode }}</td></tr>
            <tr><th>Jenis</th><td>{{ $sarana->jenis }}</td></tr>
            <tr><th>Kondisi</th><td><span class="badge text-bg-{{ $sarana->badge_kondisi }}">{{ $sarana->kondisi }}</span></td></tr>
            <tr><th>Lokasi</th><td>{{ $sarana->lokasi }}</td></tr>
            <tr><th>Jumlah</th><td>{{ $sarana->jumlah }} unit</td></tr>
            <tr><th>Keterangan</th><td>{{ $sarana->keterangan ?: '-' }}</td></tr>
            <tr><th>Diperbarui</th><td>{{ $sarana->updated_at->format('d-m-Y H:i') }}</td></tr>
        </table>
        <a href="{{ route('admin.sarana.edit', $sarana) }}" class="btn btn-success"><i class="bi bi-pencil"></i> Edit</a>
        <a href="{{ route('admin.sarana.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div></div></div>
@endsection
