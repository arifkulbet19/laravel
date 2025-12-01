<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;

class KontakController extends Controller
{
    public function index(){
        $data=[
            'no_telp' => '6285866362393',
            'email' => 'arif@example.com'
        ];

        return view('pages.kontak', compact('data'));
    }

        public function kirim(Request $request){
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect('/kontak')
            ->withErrors($validator)
            ->withInput();
        }

        $nama = $request->input('nama');
        $email = $request->input('email');
        $pesan = $request->input('pesan');

        $nomorTelepon = '6285866362393'; //Ganti dengan nomor telepon yang ada

        $whatsappURL = "https://wa.me/" . $nomorTelepon . "?text="
        . "Nama" . urlencode($nama) . "%0a"
        . "Email" . urlencode($email) . "%0a"
        . "Pesan " . urlencode($pesan); 

        return Redirect::to($whatsappURL);
    }
    
}
