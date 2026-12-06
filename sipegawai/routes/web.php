<?php

use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PenggajianController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\StrukturController;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/pegawai');

Route::get('/struktur', [StrukturController::class, 'index'])->name('struktur');

Route::resource('pegawai', PegawaiController::class)->except('show');

Route::resource('departemen', DepartemenController::class)
    ->except('show')
    ->names(['index' => 'departemen'])
    ->parameters(['departemen' => 'departemen']);

Route::get('proyek/{proyek}/tim', [ProyekController::class, 'tim'])->name('proyek.tim');
Route::post('proyek/{proyek}/tim', [ProyekController::class, 'timTambah'])->name('proyek.tim.tambah');
Route::put('proyek/{proyek}/tim/{pegawai}', [ProyekController::class, 'timUbah'])->name('proyek.tim.ubah');
Route::delete('proyek/{proyek}/tim/{pegawai}', [ProyekController::class, 'timHapus'])->name('proyek.tim.hapus');

Route::resource('proyek', ProyekController::class)
    ->except('show')
    ->names(['index' => 'proyek'])
    ->parameters(['proyek' => 'proyek']);

Route::get('/penggajian', [PenggajianController::class, 'index'])->name('penggajian');
Route::post('/penggajian', [PenggajianController::class, 'terapkan'])->name('penggajian.terapkan');
