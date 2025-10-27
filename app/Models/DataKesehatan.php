<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataKesehatan extends Model
{
    protected $table = 'data_kesehatans';
    
    protected $fillable = [
        'id',
        'nik',
        'nama',
        'jenis_kelamin',
        'alamat',
        'riwayat_penyakit',
        'vaksinasi_ke',
        'hasil_pemeriksaan'
    ];
    
    // protected $casts = [
    //     'tanggal_lahir' => 'date',
    // ];
}
