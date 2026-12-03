<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/pegawai');

Route::get('/struktur', fn () => view('halaman', [
    'judul' => 'Struktur Organisasi',
    'keterangan' => 'Soal 5a dan 5f. Dikerjakan di tahap berikutnya.',
]));

Route::get('/pegawai', fn () => view('halaman', [
    'judul' => 'Pegawai',
    'keterangan' => 'Soal 5a, 5e, 5g, 5i, 5j dan CRUD pegawai. Dikerjakan di tahap berikutnya.',
]));

Route::get('/departemen', fn () => view('halaman', [
    'judul' => 'Departemen',
    'keterangan' => 'Soal 5b, 5c, 5h. Dikerjakan di tahap berikutnya.',
]));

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