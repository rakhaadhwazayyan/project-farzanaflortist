@extends('layouts.admin.app')
@section('title', 'Edit Akun')
@section('content')
@include('admin._judul', ['judul' => 'Edit Akun Pengelola'])
<div class="card border-0 shadow mb-4"><div class="card-body"><form action="{{ route('owner.staf.update', $dataStaf) }}" method="POST">@csrf @method('PUT') @include('owner.staf._form')</form></div></div>
@endsection
