<?php

namespace App\Http\Controllers;

use App\Models\Plantation;
use Illuminate\Http\Request;


class PlantationController extends Controller
{
    public function index(Request $request)
    {
        $plantation = $request->get('plantation');

        // Query dasar
        $query = Plantation::query();

        // Filter berdasarkan Plantation
        if ($plantation) {
            $query->where('plantation', $plantation);
        }

        // Ringkasan data
        $totalLokasi = (clone $query)
            ->distinct()
            ->count('lokasi');

        $totalAwal = (clone $query)->sum('populasi_awal');

        $totalAkhir = (clone $query)->sum('populasi_akhir');

        $selisih = $totalAwal - $totalAkhir;

        // Menghitung jumlah status
        $totalNSFC = (clone $query)
            ->where('status', 'NSFC')
            ->count();

        $totalJCSM = (clone $query)
            ->where('status', 'JCSM')
            ->count();

        $totalJBSM = (clone $query)
            ->where('status', 'JBSM')
            ->count();

        // Tabel data
        $data = (clone $query)
            ->latest()
            ->paginate(10);

        return view('dashboard', compact(
            'plantation',
            'totalLokasi',
            'totalAwal',
            'totalAkhir',
            'selisih',
            'totalNSFC',
            'totalJCSM',
            'totalJBSM',
            'data'
        ));
    }
}

