<?php

namespace Database\Seeders;

use App\Models\Aktivitas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

//Untuk mengirim data ke tabel aktivitas
class AktivitasSeeder extends Seeder
{ public function run(): void
    {
    Aktivitas::create([
        'nama_aktivitas'=> 'Arif',
        'deskripsi'=> 'Bebas',
        'tanggal'=> '2025-5-5'
    ]);
}
}
