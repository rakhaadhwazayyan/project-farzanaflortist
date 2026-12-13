@extends('layouts.admin.app')
@section('title', 'Pesanan')
@section('content')
@include('admin._judul', ['judul' => 'Data Pesanan', 'sub' => 'Konfirmasi, pantau, dan selesaikan pesanan pelanggan.'])
<div class="card border-0 shadow mb-4"><div class="card-body">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4"><input type="text" name="q" class="form-control" placeholder="Kode / nama pelanggan / penerima" value="{{ request('q') }}"></div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (\App\Models\Pesanan::STATUS as $k => $i)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $i[0] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-primary">Filter</button> <a href="{{ route('admin.pesanan.index') }}" class="btn btn-gray-200">Reset</a></div>
    </form>
    <div class="table-responsive"><table class="table table-centered table-nowrap mb-0 rounded">
        <thead class="thead-light"><tr><th class="border-0">Kode</th><th class="border-0">Pelanggan</th><th class="border-0">Model</th><th class="border-0">Tgl Acara</th><th class="border-0">Total</th><th class="border-0">Status</th><th class="border-0">Pembayaran</th><th class="border-0">Aksi</th></tr></thead>
        <tbody>
        @forelse ($dataPesanan as $p)
            <tr>
                <td><strong>{{ $p->kode }}</strong><br><small class="text-muted">{{ $p->created_at->translatedFormat('d M Y') }}</small></td>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->nama_produk }}<br><small>{{ $p->ukuran }}</small></td>
                <td>{{ $p->tanggal_acara->translatedFormat('d M Y') }}</td>
                <td>{{ $p->status === 'menunggu_konfirmasi' ? '-' : \App\Support\Util::rupiah($p->total) }}</td>
                <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                <td><span class="badge bg-{{ $p->status_pembayaran[1] }}">{{ $p->status_pembayaran[0] }}</span></td>
                <td>
                    <a href="{{ route('admin.pesanan.show', $p) }}" class="btn btn-primary btn-sm">Buka</a>
                    @if (auth()->user()->isAdmin())
                        <form action="{{ route('admin.pesanan.destroy', $p) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus pesanan {{ $p->kode }} secara permanen?')">
                            @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">Tidak ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="mt-3">{{ $dataPesanan->links() }}</div>
</div></div>
@endsection
