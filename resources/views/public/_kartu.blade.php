<a href="{{ route('sarana.show', $s) }}" class="text-decoration-none text-reset">
    <div class="card card-sarana h-100">
        <img src="{{ $s->gambar_url }}" alt="{{ $s->nama_sarana }}" loading="lazy">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <h5 class="card-title fw-bold mb-0">{{ $s->nama_sarana }}</h5>
                <span class="badge text-bg-{{ $s->badge_kondisi }}">{{ $s->kondisi }}</span>
            </div>
            <div class="text-muted small mb-2">{{ $s->kode }} &middot; {{ $s->jenis }}</div>
            <div class="small"><i class="bi bi-geo-alt text-brand"></i> {{ $s->lokasi }} &nbsp; <i class="bi bi-stack text-brand"></i> {{ $s->jumlah }} unit</div>
        </div>
    </div>
</a>
