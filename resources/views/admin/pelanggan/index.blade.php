@extends('layouts.admin.app')
@section('title', 'Pelanggan')
@section('content')
@include('admin._judul', ['judul' => 'Data Pelanggan', 'sub' => 'Daftar seluruh pelanggan terdaftar.', 'tombolUrl' => route('admin.pelanggan.create'), 'tombolLabel' => '+ Tambah Pelanggan'])
<div class="card border-0 shadow mb-4"><div class="card-body">
    <form method="GET" class="row g-2 mb-3"><div class="col-md-4"><input type="text" name="q" class="form-control" placeholder="Cari nama / email / telepon" value="{{ request('q') }}"></div><div class="col-auto"><button class="btn btn-primary">Cari</button></div></form>
    <div class="table-responsive"><table class="table table-centered table-nowrap mb-0 rounded">
        <thead class="thead-light"><tr><th class="border-0">Nama</th><th class="border-0">Email</th><th class="border-0">Telepon</th><th class="border-0">Pesanan</th><th class="border-0">Aksi</th></tr></thead>
        <tbody>
        @forelse ($dataPelanggan as $item)
            <tr>
                <td>{{ $item->name }}</td><td>{{ $item->email }}</td><td>{{ $item->phone ?: '-' }}</td><td>{{ $item->pesanan_count }}</td>
                <td>
                    <a href="{{ route('admin.pelanggan.edit', $item) }}" class="btn btn-info btn-sm">Edit</a>
                    <form action="{{ route('admin.pelanggan.destroy', $item) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                        @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Belum ada pelanggan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="mt-3">{{ $dataPelanggan->links() }}</div>
</div></div>
@endsection
