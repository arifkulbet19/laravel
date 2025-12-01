<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(){
        $nama = "Arif";
        $email = "arrifkarrim@gmail.com";
        $bio = "Saya adalah seorang web developer yang sedang menyamar sebagai pendaki kalcer.";
        return view('profile', compact('nama', 'email', 'bio'));
    }
}
