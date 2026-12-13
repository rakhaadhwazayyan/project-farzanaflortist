@extends('layouts.admin.app')
@section('title', 'Kategori')
@section('content')
@include('admin._judul', ['judul' => 'Kategori Papan Bunga', 'sub' => 'Kebutuhan acara untuk memudahkan pelanggan mencari produk.', 'tombolUrl' => route('admin.kategori.create'), 'tombolLabel' => '+ Tambah Kategori'])
<div class="card border-0 shadow mb-4"><div class="card-body"><div class="table-responsive">
    <table class="table table-centered table-nowrap mb-0 rounded">
        <thead class="thead-light"><tr><th class="border-0">Nama</th><th class="border-0">Deskripsi</th><th class="border-0">Jumlah Produk</th><th class="border-0">Aksi</th></tr></thead>
        <tbody>
        @forelse ($dataKategori as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>{{ \Illuminate\Support\Str::limit($item->deskripsi, 60) }}</td>
                <td>{{ $item->produk_count }}</td>
                <td>
                    <a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-info btn-sm">Edit</a>
                    <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Belum ada kategori.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div></div>
@endsection
