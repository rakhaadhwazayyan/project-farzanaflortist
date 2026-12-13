@extends(auth()->user()->isCustomer() ? 'layouts.store' : 'layouts.admin.app')
@section('title', 'Notifikasi')
@section('content')

<div class="d-flex justify-content-between align-items-center {{ auth()->user()->isCustomer() ? 'mb-3' : 'py-4' }}">
    <div>
        <h2 class="{{ auth()->user()->isCustomer() ? '' : 'h4' }} mb-0">Notifikasi</h2>
        <p class="text-tan mb-0">Pemberitahuan perubahan status dan aktivitas pesanan.</p>
    </div>
    <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
        @csrf
        <button class="btn btn-outline-primary btn-sm"><i class="bi bi-check2-all"></i> Tandai semua dibaca</button>
    </form>
</div>

<div class="card shadow-sm border-0">
    <div class="list-group list-group-flush">
        @forelse ($notifikasi as $n)
            <a href="{{ route('notifikasi.baca', $n) }}" class="list-group-item list-group-item-action {{ $n->dibaca_at ? '' : 'notif-baru' }}">
                <div class="d-flex justify-content-between">
                    <h6 class="mb-1">@if (! $n->dibaca_at)<span class="badge bg-warning text-dark me-1">Baru</span>@endif{{ $n->judul }}</h6>
                    <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                </div>
                <p class="mb-0 small">{{ $n->isi }}</p>
            </a>
        @empty
            <div class="list-group-item text-center text-muted py-5"><i class="bi bi-bell-slash fs-2"></i><br>Belum ada notifikasi.</div>
        @endforelse
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $notifikasi->links() }}</div>
@endsection
