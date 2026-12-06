<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class StrukturController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));

        // Kelompokkan pegawai berdasarkan atasannya. Kunci 0 = tidak punya atasan (akar)
        $anak = [];
        $semua = Pegawai::semuaHubungan();
        foreach ($semua as $r) {
            $anak[$r->id_atasan ?? 0][] = $r;
        }

        // Pencarian: kumpulkan nama pegawai yang cocok untuk disorot di pohon
        $cocok = [];
        if ($cari !== '') {
            foreach ($semua as $r) {
                if (mb_stripos($r->pegawai, $cari) !== false) {
                    $cocok[$r->id_pegawai] = true;
                }
            }
        }

        return view('struktur.index', [
            'cari'    => $cari,
            'anak'    => $anak,
            'cocok'   => $cocok,
            'atasan3' => Pegawai::atasanBanyakBawahan($cari),
        ]);
    }
}