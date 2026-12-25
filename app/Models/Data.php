<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Data extends Model
{
    use HasFactory;

    protected $table = 'data';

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
}
