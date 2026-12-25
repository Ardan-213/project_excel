<?php

namespace App\Imports;

use App\Models\Data;
use Maatwebsite\Excel\Concerns\ToModel;

class DataImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        if (empty($row['Plantation code'])) {
            return null;
        }

        return new Data([
            'plantation_code' => $row['Plantation code'],
            'lokasi' => $row['lokasi'],
            'status' => $row['status'],
            'kode_bibit_lokasi' => $row['kode_bibit_lokasi'],
            'luas_aktif_tanaman' => $row['luas_aktif_tanaman'],
            'luas_bruto' => $row['luas_bruto'],
            'luas_netto' => $row['luas_netto'],
            'tanggal_mulai_tanam' => $row['tanggal_mulai_tanam'],
            'tanggal_mulai_perawatan' => $row['tanggal_mulai_perawatan'],
            'populasi_awal' => $row['populasi_awal'],
            'populasi_akhir' => $row['populasi_akhir'],
            'tanggal_perubahan_status' => $row['tanggal_perubahan_status'],
        ]);
    }
}
