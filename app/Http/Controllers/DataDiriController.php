<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataDiriController extends Controller
{
    //
    public function index(){
        $data=[
            'nama' => 'Arif Rohman Karim',
            'kota' => 'Blora',
            'no_telp' => '08123456789',
            'email' => 'arips@example.com'
        ];
        return view('pages.dataDiri', compact('data'));

}

}
