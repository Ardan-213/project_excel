<?php

use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlantationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/data', [DataController::class, 'index'])->name('data.index');
Route::get('/data/import', [DataController::class, 'halaman_import'])->name('data.import');
Route::post('/data/import', [DataController::class, 'proses_import'])->name('data.proses_import');
