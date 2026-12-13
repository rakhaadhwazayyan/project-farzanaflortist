@extends('layouts.admin.app')
@section('title', 'Pembayaran')
@section('content')
@include('admin._judul', ['judul' => 'Verifikasi Pembayaran', 'sub' => 'Periksa bukti transfer yang diunggah pelanggan.'])
<div class="mb-3 d-flex gap-2 flex-wrap">
    @foreach (['menunggu' => 'Menunggu', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak', 'semua' => 'Semua'] as $k => $l)
        <a href="{{ route('admin.pembayaran.index', ['status' => $k]) }}" class="btn btn-sm {{ $status === $k ? 'btn-primary' : 'btn-gray-200' }}">{{ $l }}</a>
    @endforeach
</div>
<div class="card border-0 shadow mb-4"><div class="card-body"><div class="table-responsive"><table class="table table-centered table-nowrap mb-0 rounded">
    <thead class="thead-light"><tr><th class="border-0">Bukti</th><th class="border-0">Pesanan</th><th class="border-0">Pelanggan</th><th class="border-0">Jenis</th><th class="border-0">Jumlah</th><th class="border-0">Status</th><th class="border-0">Aksi</th></tr></thead>
    <tbody>
    @forelse ($dataPembayaran as $b)
        <tr>
            <td><img src="{{ $b->bukti_url }}" class="bukti-thumb zoomable" alt=""></td>
            <td><a href="{{ route('admin.pesanan.show', $b->pesanan) }}">{{ $b->pesanan->kode }}</a><br><small>{{ $b->created_at->translatedFormat('d M Y H:i') }}</small></td>
            <td>{{ $b->pesanan->user->name }}</td>
            <td>{{ $b->tipe_label }}</td>
            <td>@rupiah($b->jumlah)</td>
            <td><span class="badge bg-{{ $b->status_badge }}">{{ ucfirst($b->status) }}</span></td>
            <td>
                @if ($b->status === 'menunggu')
                    <div class="d-flex gap-1">
                        <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $b) }}">@csrf @method('PATCH')<button class="btn btn-success btn-sm">Verifikasi</button></form>
                        <form method="POST" action="{{ route('admin.pembayaran.tolak', $b) }}" class="d-flex gap-1">@csrf @method('PATCH')
                            <input type="text" name="catatan_admin" class="form-control form-control-sm" placeholder="Alasan" required style="width:130px">
                            <button class="btn btn-outline-danger btn-sm">Tolak</button></form>
                    </div>
                @else
                    <small class="text-muted">{{ $b->catatan_admin }}</small>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
</table></div><div class="mt-3">{{ $dataPembayaran->links() }}</div></div></div>
@endsection
