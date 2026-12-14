@extends('admin.layouts.admin')
@section('title', 'Data Sarana')
@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <a href="{{ route('admin.sarana.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Tambah Sarana</a>
    <a href="{{ route('admin.sarana.laporan') }}" target="_blank" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
</div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <table id="tabelSarana" class="table table-striped table-hover align-middle w-100">
        <thead><tr><th>ID</th><th>Gambar</th><th>Nama Sarana</th><th>Jenis</th><th>Kondisi</th><th>Lokasi</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
        @foreach ($daftar as $s)
            <tr>
                <td>{{ $s->kode }}</td>
                <td><img src="{{ $s->gambar_url }}" class="thumb" alt="{{ $s->nama_sarana }}"></td>
                <td>{{ $s->nama_sarana }}</td>
                <td>{{ $s->jenis }}</td>
                <td><span class="badge text-bg-{{ $s->badge_kondisi }}">{{ $s->kondisi }}</span></td>
                <td>{{ $s->lokasi }}</td>
                <td class="text-center text-nowrap">
                    <a href="{{ route('admin.sarana.show', $s) }}" class="btn btn-sm btn-info text-white" title="Detail"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.sarana.edit', $s) }}" class="btn btn-sm btn-success" title="Edit"><i class="bi bi-pencil"></i></a>
                    <button type="button" class="btn btn-sm btn-danger btn-hapus" data-url="{{ route('admin.sarana.destroy', $s) }}" data-nama="{{ $s->nama_sarana }}" title="Hapus"><i class="bi bi-trash"></i></button>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div></div>

<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><form method="POST" id="formHapus" class="modal-content">
        @csrf @method('DELETE')
        <div class="modal-header"><h5 class="modal-title">Hapus Data</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">Yakin ingin menghapus <strong id="namaHapus"></strong>? Tindakan ini tidak bisa dibatalkan.</div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger">Ya, Hapus</button></div>
    </form></div>
</div>
@endsection
@push('scripts')
<script>
$(function () {
    $('#tabelSarana').DataTable({
        pageLength: 10,
        columnDefs: [{ orderable: false, targets: [1, 6] }],
        language: {
            search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data', infoFiltered: '(disaring dari _MAX_ data)', zeroRecords: 'Data tidak ditemukan',
            paginate: { first: 'Awal', last: 'Akhir', next: 'Berikut', previous: 'Sebelum' }
        }
    });
    const modal = new bootstrap.Modal('#modalHapus');
    $('#tabelSarana').on('click', '.btn-hapus', function () {
        $('#formHapus').attr('action', $(this).data('url'));
        $('#namaHapus').text($(this).data('nama'));
        modal.show();
    });
});
</script>
@endpush
