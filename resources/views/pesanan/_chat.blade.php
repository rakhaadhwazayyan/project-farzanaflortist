{{-- Percakapan pelanggan - admin pada sebuah pesanan. Variabel: $pesanan, $aksi (rute kirim) --}}
<div class="chat-box mb-3" id="chatBox">
    @forelse ($pesanan->pesan as $m)
        <div class="chat-baris {{ $m->user_id === auth()->id() ? 'saya' : '' }}">
            <div class="chat-gelembung">
                <span class="chat-nama">{{ $m->user->name }} ({{ $m->user->role_label }}) &bull; {{ $m->created_at->diffForHumans() }}</span>
                {!! nl2br(e($m->isi)) !!}
            </div>
        </div>
    @empty
        <div class="text-center text-muted small">Belum ada percakapan. Tulis pertanyaan Anda di bawah.</div>
    @endforelse
</div>
<form method="POST" action="{{ $aksi }}" class="d-flex gap-2">
    @csrf
    <input type="text" name="isi" class="form-control" placeholder="{{ $placeholder ?? 'Tulis pesan...' }}" maxlength="1000" required>
    <button class="btn btn-primary"><i class="bi bi-send"></i></button>
</form>
@push('scripts')
<script>var cb = document.getElementById('chatBox'); if (cb) cb.scrollTop = cb.scrollHeight;</script>
@endpush
