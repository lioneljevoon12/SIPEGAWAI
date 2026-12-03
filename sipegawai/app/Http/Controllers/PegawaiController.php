<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $dept = (string) $request->query('dept', '');
        $halaman = max(1, (int) $request->query('halaman', 1));
        $perHalaman = 10;

        $total = Pegawai::hitung($cari, $dept);
        $jumlahHalaman = max(1, (int) ceil($total / $perHalaman));
        $halaman = min($halaman, $jumlahHalaman);

        $pegawai = Pegawai::daftar($cari, $dept, $perHalaman, ($halaman - 1) * $perHalaman);
        $departemen = Departemen::semua();

        return view('pegawai.index', compact('pegawai', 'departemen', 'cari', 'dept', 'halaman', 'jumlahHalaman'));
    }
}