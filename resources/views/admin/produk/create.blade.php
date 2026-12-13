@extends('layouts.admin.app')
@section('title', 'Tambah Produk')
@section('content')
@include('admin._judul', ['judul' => 'Tambah Produk'])
<div class="card border-0 shadow mb-4"><div class="card-body">
    <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">@csrf @include('admin.produk._form')</form>
</div></div>
@endsection
