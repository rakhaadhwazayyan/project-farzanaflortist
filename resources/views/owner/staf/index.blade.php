@extends('layouts.admin.app')
@section('title', 'Akun Pengelola')
@section('content')
@include('admin._judul', ['judul' => 'Akun Pengelola', 'sub' => 'Kelola akun admin dan owner.', 'tombolUrl' => route('owner.staf.create'), 'tombolLabel' => '+ Tambah Akun'])
<div class="card border-0 shadow mb-4"><div class="card-body"><div class="table-responsive"><table class="table table-centered table-nowrap mb-0 rounded">
    <thead class="thead-light"><tr><th class="border-0">Nama</th><th class="border-0">Email</th><th class="border-0">Telepon</th><th class="border-0">Peran</th><th class="border-0">Aksi</th></tr></thead>
    <tbody>
    @foreach ($dataStaf as $item)
        <tr>
            <td>{{ $item->name }}</td><td>{{ $item->email }}</td><td>{{ $item->phone ?: '-' }}</td>
            <td><span class="badge bg-{{ $item->isOwner() ? 'secondary' : 'primary' }}">{{ $item->role_label }}</span></td>
            <td>
                <a href="{{ route('owner.staf.edit', $item) }}" class="btn btn-info btn-sm">Edit</a>
                @if ($item->id !== auth()->id())
                <form action="{{ route('owner.staf.destroy', $item) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus akun ini?')">
                    @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button>
                </form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table></div></div></div>
@endsection
