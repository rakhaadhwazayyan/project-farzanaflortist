@extends('layouts.admin.app')
@section('title', 'Edit Kategori')
@section('content')
@include('admin._judul', ['judul' => 'Edit Kategori'])
<div class="card border-0 shadow mb-4"><div class="card-body" style="max-width:640px">
    <form action="{{ route('admin.kategori.update', $dataKategori) }}" method="POST">@csrf @method('PUT') @include('admin.kategori._form')</form>
</div></div>
@endsection
