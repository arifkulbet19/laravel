@extends('layouts.master')

@section('content')
<div class="container py-5">
  <div class="shadow card">
    <div class="text-center card-body">
      <img src="{{ asset('images/LOGO ARIFFFFFF.jpg')}}" alt="Foto Profil" class="mb-3 rounded-circle" width="150">
      <h1 class="card-title">{{ $data['nama'] }} S.kom</h1>
      <p class="text-muted">Web Developer | UI/UX Designer | Freelancer</p>
    </div>

    <div class="card-body">
      <h4>Data Diri</h4>
      <ul class="mb-4 list-group list-group-flush">
        <li class="list-group-item"><strong>Nama:</strong> {{ $data['nama'] }}</li>
        <li class="list-group-item"><strong>Tempat, Tanggal Lahir:</strong> {{ $data['kota'] }}, 1 Januari 2000</li>
        <li class="list-group-item"><strong>Alamat:</strong> Jalan Mawar No. 123, {{ $data['kota'] }}</li>
        <li class="list-group-item"><strong>Email:</strong> {{ $data['email'] }}</li>
        <li class="list-group-item"><strong>Telepon:</strong> {{ $data['no_telp'] }}</li>
      </ul>

      <h4>Pendidikan</h4>
      <p><strong>S1 Teknik Informatika</strong> – Universitas Sains Al-qur'an Jawa Tengah (2023–2027)</p>

      <h4>Keahlian</h4>
      <div class="mb-4 row">
        <div class="col-md-6">
          <ul>
            <li>HTML, CSS, JavaScript, PHP</li>
            <li>React, Vue.js, Laravel</li>
          </ul>
        </div>
        <div class="col-md-6">
          <ul>
            <li>Laravel, Node.js</li>
            <li>UI/UX Design</li>
          </ul>
        </div>
      </div>

      <h4>Pengalaman Kerja</h4>
      <div class="mb-4">
        <h5>Web Developer – PT. Teknologi Indonesia (2024–2030)</h5>
        <ul>
          <li>Mengembangkan dan memelihara website perusahaan.</li>
          <li>Bekerja sama dengan tim desain untuk meningkatkan pengalaman pengguna.</li>
        </ul>
      </div>
    </div>
  </div>
</div>
@endsection
