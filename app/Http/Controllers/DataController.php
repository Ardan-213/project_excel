<?php

namespace App\Http\Controllers;

use App\Imports\DataImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DataController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.data.index');
    }

    public function halaman_import(Request $request)
    {
        return view('pages.data.import');
    }

    public function proses_import(Request $request)
    {

        Excel::import(new DataImport, $request->file('file'));

        return redirect()->route('data.index')->with('success', 'Data berhasil diimpor.');
    }
}
