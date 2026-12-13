{{-- Riwayat perkembangan pesanan (ID-C1/C2) --}}
<ul class="timeline">
    @forelse ($pesanan->progres as $p)
        <li>
            <div class="fw-semibold">{{ $p->status_label }}</div>
            <div>{{ $p->keterangan }}</div>
            @if ($p->foto_url)
                <img src="{{ $p->foto_url }}" class="foto-progres zoomable" alt="Foto progres">
            @endif
            <div class="waktu">{{ $p->created_at->translatedFormat('d M Y, H:i') }}@if ($p->user) &bull; {{ $p->user->name }}@endif</div>
        </li>
    @empty
        <li class="text-muted">Belum ada catatan perkembangan.</li>
    @endforelse
</ul>
