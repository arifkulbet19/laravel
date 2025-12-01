<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class AdminController extends Controller
{
    function index()
    {
        echo "Halo, selamat datang";
        echo "<h1>" . FacadesAuth::user()->name ."</h1>";
        echo "<a href='/logout'>Logout >></a></a>";
    }
    function operator()
    {
        echo "Halo, selamat datang di halaman operator";
        echo "<h1>" . FacadesAuth::user()->name ."</h1>";
        echo "<a href='/logout'>Logout >></a></a>";
    }
    function keuangan()
    {
        echo "Halo, selamat datang di halaman keuangan";
        echo "<h1>" . FacadesAuth::user()->name ."</h1>";
        echo "<a href='/logout'>Logout >></a></a>";
    }
     public function marketing()
    {
        echo "Halo, selamat datang di halaman marketing";
        echo "<h1>" . FacadesAuth::user()->name ."</h1>";
        echo "<a href='/logout'>Logout >></a></a>";
        return view('HomeMarketing');
    }
}
