<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/cek-db', function () {
    return [
        'departemen' => DB::table('departemen')->count(),
        'pegawai'    => DB::table('pegawai')->count(),
        'proyek'     => DB::table('proyek')->count(),
        'penugasan'  => DB::table('penugasan')->count(),
        'view_v_pegawai_dept' => count(DB::select('SELECT * FROM v_pegawai_dept')),
    ];
});

Route::get('/', function () {
    return view('welcome');
});
