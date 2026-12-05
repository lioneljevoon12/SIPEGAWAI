<?php

use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\ProyekController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/pegawai');

Route::get('/struktur', fn () => view('halaman', [
    'judul' => 'Struktur Organisasi',
    'keterangan' => 'Soal 5a dan 5f. Dikerjakan di tahap berikutnya.',
]));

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

Route::get('/penggajian', fn () => view('halaman', [
    'judul' => 'Penggajian',
    'keterangan' => 'Soal 5e dan 5j. Dikerjakan di tahap berikutnya.',
]));

Route::get('/cek-db', function () {
    return [
        'departemen' => DB::table('departemen')->count(),
        'pegawai'    => DB::table('pegawai')->count(),
        'proyek'     => DB::table('proyek')->count(),
        'penugasan'  => DB::table('penugasan')->count(),
        'view_v_pegawai_dept' => count(DB::select('SELECT * FROM v_pegawai_dept')),
    ];
});