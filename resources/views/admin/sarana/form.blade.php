@php $edit = $sarana->exists; @endphp
@extends('admin.layouts.admin')
@section('title', $edit ? 'Edit Sarana' : 'Tambah Sarana')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body p-4">
    <form method="POST" action="{{ $edit ? route('admin.sarana.update', $sarana) : route('admin.sarana.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($edit) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nama Sarana <span class="text-danger">*</span></label>
                <input type="text" name="nama_sarana" value="{{ old('nama_sarana', $sarana->nama_sarana) }}" class="form-control @error('nama_sarana') is-invalid @enderror">
                @error('nama_sarana')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Jumlah (unit) <span class="text-danger">*</span></label>
                <input type="number" name="jumlah" min="1" value="{{ old('jumlah', $sarana->jumlah) }}" class="form-control @error('jumlah') is-invalid @enderror">
                @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Jenis <span class="text-danger">*</span></label>
                <select name="jenis" class="form-select @error('jenis') is-invalid @enderror">
                    <option value="">-- Pilih jenis --</option>
                    @foreach (\App\Models\Sarana::JENIS as $j)<option value="{{ $j }}" @selected(old('jenis', $sarana->jenis) === $j)>{{ $j }}</option>@endforeach
                </select>
                @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Kondisi <span class="text-danger">*</span></label>
                <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror">
                    <option value="">-- Pilih kondisi --</option>
                    @foreach (\App\Models\Sarana::KONDISI as $k)<option value="{{ $k }}" @selected(old('kondisi', $sarana->kondisi) === $k)>{{ $k }}</option>@endforeach
                </select>
                @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                <input type="text" name="lokasi" list="listLokasi" value="{{ old('lokasi', $sarana->lokasi) }}" class="form-control @error('lokasi') is-invalid @enderror">
                <datalist id="listLokasi"><option value="Area Makan Utama"><option value="Area Makan Luar"><option value="Area Kasir"><option value="Dapur Utama"><option value="Gudang Bahan"></datalist>
                @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $sarana->keterangan) }}</textarea>
                @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Gambar @unless($edit)<span class="text-danger">*</span>@endunless</label>
                <input type="file" name="gambar" accept="image/*" id="inputGambar" class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">JPG/PNG/WEBP, maksimal 2 MB.@if($edit) Kosongkan jika tidak ingin mengganti gambar.@endif</div>
            </div>
            <div class="col-md-6">
                <img id="preview" src="{{ $edit ? $sarana->gambar_url : '' }}" class="rounded border {{ $edit ? '' : 'd-none' }}" style="max-height:140px" alt="Preview">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-brand"><i class="bi bi-save"></i> Simpan</button>
            <a href="{{ route('admin.sarana.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection
@push('scripts')
<script>
document.getElementById('inputGambar').addEventListener('change', function () {
    const f = this.files[0], img = document.getElementById('preview');
    if (f) { img.src = URL.createObjectURL(f); img.classList.remove('d-none'); }
});
</script>
@endpush
