@extends('layouts.admin.app')
@section('title', 'Tambah Akun')
@section('content')
@include('admin._judul', ['judul' => 'Tambah Akun Pengelola'])
<div class="card border-0 shadow mb-4"><div class="card-body"><form action="{{ route('owner.staf.store') }}" method="POST">@csrf @include('owner.staf._form')</form></div></div>
@endsection
