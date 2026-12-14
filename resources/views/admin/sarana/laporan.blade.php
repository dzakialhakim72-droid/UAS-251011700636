<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Data Sarana</title>
<style>
    body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#222}
    h2{margin:0;font-size:16px}.sub{color:#666;margin:2px 0 10px}
    table{width:100%;border-collapse:collapse}
    th{background:#e8590c;color:#fff;padding:6px;text-align:left;font-size:9.5px}
    td{border-bottom:1px solid #ddd;padding:5px;vertical-align:middle}
    tr:nth-child(even) td{background:#fff7ef}
    .ringkas{margin:6px 0 10px}.ringkas span{display:inline-block;margin-right:14px}
    .foot{margin-top:14px;font-size:9px;color:#666}
</style>
</head>
<body>
<h2>LAPORAN DATA SARANA DAN PRASARANA</h2>
<div class="sub">Kantin Yayasan Al Hasra &middot; Dicetak: {{ $tanggal }}</div>
<div class="ringkas"><strong>Total: {{ $daftar->count() }} data</strong> &nbsp;|&nbsp;
    @foreach ($ringkasan as $k => $n)<span>{{ $k }}: <strong>{{ $n }}</strong></span>@endforeach
</div>
<table>
    <thead><tr><th style="width:4%">No</th><th style="width:8%">ID</th><th style="width:12%">Gambar</th><th>Nama Sarana</th><th>Jenis</th><th>Kondisi</th><th>Lokasi</th><th style="width:6%">Jumlah</th></tr></thead>
    <tbody>
    @forelse ($daftar as $s)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $s->kode }}</td>
            <td>@if ($s->foto_uri)<img src="{{ $s->foto_uri }}" style="width:70px;height:auto">@else - @endif</td>
            <td>{{ $s->nama_sarana }}</td>
            <td>{{ $s->jenis }}</td>
            <td>{{ $s->kondisi }}</td>
            <td>{{ $s->lokasi }}</td>
            <td>{{ $s->jumlah }}</td>
        </tr>
    @empty
        <tr><td colspan="8" style="text-align:center">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
<div class="foot">Dokumen ini dihasilkan otomatis oleh aplikasi Sarana Prasarana Kantin Al Hasra.</div>
</body>
</html>
