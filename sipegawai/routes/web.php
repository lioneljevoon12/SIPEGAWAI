<?php

use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\DepartemenController;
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

Route::get('/proyek', fn () => view('halaman', [
    'judul' => 'Proyek',
    'keterangan' => 'Soal 5d, 5i dan kelola penugasan. Dikerjakan di tahap berikutnya.',
]));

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