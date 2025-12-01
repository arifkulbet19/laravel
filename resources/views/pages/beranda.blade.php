@extends('layouts.master')
@section('no-navbar')
@section('content')
 <body>
    <div class="vh-100">
        <div class="d-flex bd-highlight justify-content-center align-items-center">
             <div class="p-2 flex-grow-1 bd-highlight align-self-center"><img src="{{ asset('images/LOGO ARIFFFFFF.jpg')}}" alt="Foto Profil" class="mb-3 rounded-circle" width="150"></div>
             <div class="p-2 bd-highlight align-self-center"> 
                  <h1>Selamat Datang di Portofolio Saya</h1>
                  <p class="lead">Halo, saya {{$data['nama']}}. Selamat datang di portofolio saya!</p>
        </div>
    </div>
 </body>
    
@endsection
@section('no-footer')
@endsection