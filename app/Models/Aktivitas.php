<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'aktivitas'; // Ganti 'aktivitas' dengan nama tabel yang sesuai

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id'; // Ganti 'id' dengan nama primary key yang sesuai

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true; // Atur ke false jika tidak menggunakan timestamps

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nama_aktivitas',
        'email',
        'deskripsi',
        'tanggal',      // Ganti dengan nama kolom yang sesuai
        // tambahkan kolom lain yang ingin di-assign secara massal
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        // tambahkan atribut yang ingin disembunyikan
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        // 'attribute' => 'type', // contoh: 'tanggal_mulai' => 'datetime',
    ];
}