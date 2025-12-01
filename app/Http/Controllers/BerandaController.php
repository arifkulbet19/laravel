<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaController extends Controller
{
    //
    public function index(){
        $data =[
            'nama' => 'Arif Rohman Karim',
            'umur' => '15 Tahun'
            ];
        return view('pages.beranda',compact('data'));
    }

}
