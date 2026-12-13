@extends('layouts.admin.app')
@section('title', 'Produk')
@section('content')
@include('admin._judul', ['judul' => 'Produk Papan Bunga', 'sub' => 'Kelola katalog, harga, dan foto galeri.', 'tombolUrl' => route('admin.produk.create'), 'tombolLabel' => '+ Tambah Produk'])
<div class="card border-0 shadow mb-4"><div class="card-body">
    <form method="GET" class="row g-2 mb-3"><div class="col-md-4"><input type="text" name="q" class="form-control" placeholder="Cari nama produk" value="{{ request('q') }}"></div><div class="col-auto"><button class="btn btn-primary">Cari</button></div></form>
    <div class="table-responsive">
    <table class="table table-centered table-nowrap mb-0 rounded">
        <thead class="thead-light"><tr><th class="border-0">Foto</th><th class="border-0">Nama</th><th class="border-0">Kategori</th><th class="border-0">Jenis / Ukuran</th><th class="border-0">Harga</th><th class="border-0">Status</th><th class="border-0">Aksi</th></tr></thead>
        <tbody>
        @forelse ($dataProduk as $item)
            <tr>
                <td><img src="{{ $item->foto_url }}" class="foto-thumb" alt=""></td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->kategori->nama }}</td>
                <td>{{ $item->jenis }}<br><small>{{ $item->ukuran }}</small></td>
                <td>@rupiah($item->harga)</td>
                <td><span class="badge bg-{{ $item->aktif ? 'success' : 'secondary' }}">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td>
                    <a href="{{ route('admin.produk.edit', $item) }}" class="btn btn-info btn-sm">Edit</a>
                    <form action="{{ route('admin.produk.destroy', $item) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus produk ini beserta fotonya?')">
                        @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="mt-3">{{ $dataProduk->links() }}</div>
</div></div>
@endsection
