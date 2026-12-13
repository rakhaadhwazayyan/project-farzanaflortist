@extends('layouts.admin.app')
@section('title', 'Tambah Kategori')
@section('content')
@include('admin._judul', ['judul' => 'Tambah Kategori'])
<div class="card border-0 shadow mb-4"><div class="card-body" style="max-width:640px">
    <form action="{{ route('admin.kategori.store') }}" method="POST">@csrf @include('admin.kategori._form')</form>
</div></div>
@endsection
