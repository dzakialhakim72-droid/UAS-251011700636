@extends('admin.layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="card stat-card"><div class="card-body"><div class="text-muted small">Total Sarana</div><div class="fs-2 fw-bold">{{ $total }}</div></div></div></div>
    @php $warna = ['Baik' => 'success', 'Rusak Ringan' => 'warning', 'Rusak Berat' => 'danger']; @endphp
    @foreach ($perKondisi as $kondisi => $jml)
        <div class="col-6 col-xl-3"><div class="card stat-card"><div class="card-body"><div class="text-muted small">{{ $kondisi }}</div><div class="fs-2 fw-bold text-{{ $warna[$kondisi] }}">{{ $jml }}</div></div></div></div>
    @endforeach
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card stat-card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Sarana per Jenis</h6>
            @foreach ($perJenis as $j)
                <div class="mb-2"><div class="d-flex justify-content-between small"><span>{{ $j->jenis }}</span><span>{{ $j->total }}</span></div>
                <div class="progress" style="height:8px"><div class="progress-bar bg-warning" style="width: {{ $total ? round($j->total / $total * 100) : 0 }}%"></div></div></div>
            @endforeach
        </div></div>
    </div>
    <div class="col-lg-7">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="d-flex justify-content-between mb-3"><h6 class="fw-bold mb-0">Data Terbaru</h6><a href="{{ route('admin.sarana.index') }}" class="small text-decoration-none">Kelola</a></div>
            <table class="table table-sm align-middle mb-0">
                @foreach ($terbaru as $s)
                    <tr><td style="width:70px"><img src="{{ $s->gambar_url }}" class="thumb" alt=""></td><td>{{ $s->nama_sarana }}<div class="small text-muted">{{ $s->lokasi }}</div></td><td class="text-end"><span class="badge text-bg-{{ $s->badge_kondisi }}">{{ $s->kondisi }}</span></td></tr>
                @endforeach
            </table>
        </div></div>
    </div>
</div>
@endsection
