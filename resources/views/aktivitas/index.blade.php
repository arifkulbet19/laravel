@extends('layouts.master')

@section('content')
<div class="container-fluid bg-light py-5">
    <div class="container">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">📋 Daftar Aktivitas</h1>
            <a href="{{ route('aktivitas.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Aktivitas
            </a>
        </div>

        <!-- Alert -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Table -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kegiatan</th>
            <th>Email</th>
            <th>Deskripsi</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($aktivitas as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_aktivitas }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->deskripsi }}</td>
                <td>{{ $item->tanggal }}</td>
                <td class="d-flex">
                    <a href="{{ route('aktivitas.edit',$item->id) }}" class="btn btn-sm btn-primary me-2">
                        Edit
                    </a>
                    <form action="{{ route('aktivitas.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus aktivitas ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
