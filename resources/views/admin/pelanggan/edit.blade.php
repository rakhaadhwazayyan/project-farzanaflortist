@extends('layouts.admin.app')
@section('title', 'Edit Pelanggan')
@section('content')
@include('admin._judul', ['judul' => 'Edit Pelanggan'])
<div class="card border-0 shadow mb-4"><div class="card-body"><form action="{{ route('admin.pelanggan.update', $dataPelanggan) }}" method="POST">@csrf @method('PUT') @include('admin.pelanggan._form')</form></div></div>
@endsection
