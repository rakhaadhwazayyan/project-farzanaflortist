@extends('layouts.admin.app')
@section('title', 'Edit Produk')
@section('content')
@include('admin._judul', ['judul' => 'Edit Produk'])
<div class="card border-0 shadow mb-4"><div class="card-body">
    <form action="{{ route('admin.produk.update', $dataProduk) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.produk._form')</form>
</div></div>
<div class="card border-0 shadow mb-4"><div class="card-body">
    <h5>Galeri Foto</h5>
    <div class="d-flex flex-wrap gap-3">
        @forelse ($dataProduk->fotos as $f)
            <div class="text-center">
                <img src="{{ $f->url }}" class="foto-thumb zoomable" style="width:100px;height:100px" alt="">
                <form action="{{ route('admin.produk.foto.destroy', $f) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                    @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger mt-1">Hapus</button>
                </form>
            </div>
        @empty
            <span class="text-muted">Belum ada foto galeri.</span>
        @endforelse
    </div>
</div></div>
@endsection
