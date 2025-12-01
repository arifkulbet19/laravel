@extends('layouts.master')
@section('content')
<body class="bg-light">
  <div class="container py-5">
    <div class="mb-4 text-center">
      <h2>Hubungi Saya</h2>
      <p class="text-muted">Silakan isi formulir di bawah atau hubungi saya langsung melalui informasi kontak.</p>
    </div>

    <div class="row g-4">
      <!-- Form Kontak -->
      <div class="col-md-6">
        <div class="shadow-sm card">
          <div class="card-body">
            <form action="{{ route('kontak.kirim') }}" method="POST">
              @csrf
              <div class="mb-3">
                  <label for="nama" class="form-label">Nama</label>
                  <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Anda" value="{{ old('nama') }}" required>
              </div>
              <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email" placeholder="email@example.com" value="{{ old('email') }}" required>
              </div>
              <div class="mb-3">
                  <label for="pesan" class="form-label">Pesan</label>
                  <textarea class="form-control" id="pesan" name="pesan" rows="4" placeholder="Tulis pesan Anda di sini..." required>{{ old('pesan') }}</textarea>
              </div>
              <button type="submit" class="btn btn-primary">Kirim Pesan</button>
          </form>
          </div>
        </div>
      </div>
  <!-- Informasi Kontak -->
      <div class="col-md-6">
        <div class="shadow-sm card">
          <div class="card-body">
            <h5>Informasi Kontak</h5>
            <p><i class="bi bi-envelope-fill me-2"></i>{{$data['email']}}</p>
            <p><i class="bi bi-telephone-fill me-2"></i>{{$data['no_telp']}}</p>
            <p><i class="bi bi-geo-alt-fill me-2"></i> Tangerang, Banten, Indonesia</p>

            <h5 class="mt-4">Media Sosial</h5>
            <a href="#" class="btn btn-outline-dark btn-sm me-2"><i class="bi bi-instagram"></i></a>
            <a href="#" class="btn btn-outline-dark btn-sm me-2"><i class="bi bi-linkedin"></i></a>
            <a href="#" class="btn btn-outline-dark btn-sm"><i class="bi bi-github"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection