@extends('layouts.master')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg rounded-lg">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="card-title mb-0">Edit Aktivitas</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('aktivitas.update',$aktivitas->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="nama_aktivitas" class="form-label">Nama Aktivitas</label>
                                <input type="text" class="form-control" id="nama_aktivitas" name="nama_aktivitas"
                                    value="{{ $aktivitas->nama_aktivitas }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="text" class="form-control" id="email" name="email"
                                    value="{{ $aktivitas->email }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ $aktivitas->deskripsi }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal"
                                    value="{{ $aktivitas->tanggal }}" required>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('aktivitas.index') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection