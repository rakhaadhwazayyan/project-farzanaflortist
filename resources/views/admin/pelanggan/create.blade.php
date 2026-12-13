@extends('layouts.admin.app')
@section('title', 'Tambah Pelanggan')
@section('content')
@include('admin._judul', ['judul' => 'Tambah Pelanggan'])
<div class="card border-0 shadow mb-4"><div class="card-body"><form action="{{ route('admin.pelanggan.store') }}" method="POST">@csrf @include('admin.pelanggan._form')</form></div></div>
@endsection
