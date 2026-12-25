<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plantation extends Model
{
    protected $table = 'plantations';

    protected $fillable = [
        'plantation_code',
        'lokasi',
        'status',
        'kode_bibit_lokasi',
        'luas_aktif_tanaman',
        'luas_bruto',
        'luas_netto',
        'tanggal_mulai_tanam',
        'tanggal_mulai_perawatan',
        'populasi_awal',
        'populasi_akhir',
        'tanggal_perubahan_status',
    ];

    protected $casts = [
        'luas_aktif_tanaman' => 'decimal:2',
        'luas_bruto' => 'decimal:2',
        'luas_netto' => 'decimal:2',

        'tanggal_mulai_tanam' => 'date',
        'tanggal_mulai_perawatan' => 'date',
        'tanggal_perubahan_status' => 'date',

        'populasi_awal' => 'integer',
        'populasi_akhir' => 'integer',
    ];
}
