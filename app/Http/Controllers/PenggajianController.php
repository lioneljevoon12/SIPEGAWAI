<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenggajianController extends Controller
{
    private function aturan(): array
    {
        return [
            'id_dept' => ['required', 'integer', 'exists:departemen,id_dept'],
            'persen'  => ['required', 'numeric', 'gt:0', 'lte:100'],
        ];
    }

    private function pesan(): array
    {
        return [
            'id_dept.required' => 'Departemen wajib dipilih.',
            'id_dept.exists'   => 'Departemen tidak ditemukan.',
            'persen.required'  => 'Persentase kenaikan wajib diisi.',
            'persen.numeric'   => 'Persentase harus berupa angka.',
            'persen.gt'        => 'Persentase harus lebih besar dari 0.',
            'persen.lte'       => 'Persentase maksimal 100.',
        ];
    }

    public function index(Request $request)
    {
        $pratinjau = null;
        $dept = $request->query('id_dept');
        $persen = $request->query('persen');

        // Pratinjau hanya dihitung bila kedua isian dikirim dan valid
        if ($dept !== null || $persen !== null) {
            $data = $request->validate($this->aturan(), $this->pesan());
            $pratinjau = Pegawai::pratinjauKenaikan((float) $data['persen'], (int) $data['id_dept']);
        }

        $cari = trim((string) $request->query('cari', ''));

        return view('penggajian.index', [
            'departemen' => Departemen::semua(),
            'idDept'     => $dept,
            'persen'     => $persen,
            'pratinjau'  => $pratinjau,
            'cari'       => $cari,
            'pegawai'    => Pegawai::daftarGaji($cari),
            'anomali'    => Pegawai::anomaliGaji(),
        ]);
    }

    public function terapkan(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        // Soal 5e: satu perintah UPDATE, tetap dibungkus transaksi
        $jumlah = DB::transaction(
            fn () => Pegawai::naikkanGaji((float) $data['persen'], (int) $data['id_dept'])
        );

        return redirect()->route('penggajian')
            ->with('sukses', "Gaji berhasil dinaikkan {$data['persen']}%. {$jumlah} pegawai diperbarui.");
    }
}
