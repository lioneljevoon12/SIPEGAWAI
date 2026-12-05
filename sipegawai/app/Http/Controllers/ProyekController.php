<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Penugasan;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProyekController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_proyek' => ['required', 'string', 'max:50'],
            'anggaran' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'id_dept'     => ['required', 'integer', 'exists:departemen,id_dept'],
        ];
    }

    private function pesan(): array
    {
        return [
            'nama_proyek.required' => 'Nama proyek wajib diisi.',
            'nama_proyek.max'      => 'Nama proyek maksimal 50 karakter.',
            'anggaran.required'    => 'Anggaran wajib diisi.',
            'anggaran.numeric'     => 'Anggaran harus berupa angka.',
            'anggaran.min'         => 'Anggaran tidak boleh negatif.',
            'anggaran.max' => 'Anggaran terlalu besar.',
            'id_dept.required'     => 'Departemen wajib dipilih.',
            'id_dept.exists'       => 'Departemen tidak valid.',
        ];
    }

    private function daftarDepartemen(): array
    {
        return DB::select("SELECT id_dept, nama_dept FROM departemen ORDER BY nama_dept");
    }

    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));

        return view('proyek.index', [
            'cari'      => $cari,
            'statistik' => Proyek::daftar($cari),
            'semua'     => Proyek::semua($cari),
            'banyak'    => Penugasan::lebihDariDuaProyek($cari),
        ]);
    }

    public function create()
    {
        return view('proyek.form', ['proyek' => null, 'departemen' => $this->daftarDepartemen()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        DB::transaction(function () use ($data) {
            DB::select("SELECT id_proyek FROM proyek FOR UPDATE");
            $data['id_proyek'] = Proyek::idBerikutnya();
            Proyek::create($data);
        });

        return redirect()->route('proyek')->with('sukses', 'Proyek berhasil ditambahkan.');
    }

    public function edit(Proyek $proyek)
    {
        return view('proyek.form', ['proyek' => $proyek, 'departemen' => $this->daftarDepartemen()]);
    }

    public function update(Request $request, Proyek $proyek)
    {
        $data = $request->validate($this->aturan(), $this->pesan());
        $proyek->update($data);

        return redirect()->route('proyek')->with('sukses', 'Proyek berhasil diubah.');
    }

    public function destroy(Proyek $proyek)
    {
        $n = Proyek::jumlahPenugasan($proyek->id_proyek);

        if ($n > 0) {
            return redirect()->route('proyek')->with(
                'galat',
                "Proyek \"{$proyek->nama_proyek}\" tidak bisa dihapus karena masih memiliki {$n} anggota tim. "
                . "Hapus penugasannya dulu di halaman Tim."
            );
        }

        try {
            $proyek->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('proyek')->with('galat', 'Proyek tidak bisa dihapus karena masih terhubung dengan data lain.');
        }

        return redirect()->route('proyek')->with('sukses', 'Proyek berhasil dihapus.');
    }

    // ---------- Tim proyek (penugasan) ----------

    public function tim(Proyek $proyek)
    {
        return view('proyek.tim', [
            'proyek'  => $proyek,
            'tim'     => Penugasan::tim($proyek->id_proyek),
            'pilihan' => Penugasan::pegawaiBelumDitugaskan($proyek->id_proyek),
        ]);
    }

    public function timTambah(Request $request, Proyek $proyek)
    {
        $data = $request->validate([
            'id_pegawai' => ['required', 'integer', 'exists:pegawai,id_pegawai'],
            'jam_kerja'  => ['required', 'integer', 'min:1', 'max:1000'],
        ], [
            'id_pegawai.required' => 'Pegawai wajib dipilih.',
            'id_pegawai.exists'   => 'Pegawai tidak valid.',
            'jam_kerja.required'  => 'Jam kerja wajib diisi.',
            'jam_kerja.integer'   => 'Jam kerja harus bilangan bulat.',
            'jam_kerja.min'       => 'Jam kerja minimal 1.',
            'jam_kerja.max'       => 'Jam kerja maksimal 1000.',
        ]);

        if (Penugasan::ada($data['id_pegawai'], $proyek->id_proyek)) {
            return redirect()->route('proyek.tim', $proyek->id_proyek)
                ->with('galat', 'Pegawai sudah ditugaskan di proyek ini.');
        }

        Penugasan::tambah($data['id_pegawai'], $proyek->id_proyek, $data['jam_kerja']);

        return redirect()->route('proyek.tim', $proyek->id_proyek)->with('sukses', 'Anggota tim berhasil ditambahkan.');
    }

    public function timUbah(Request $request, Proyek $proyek, int $pegawai)
    {
        $data = $request->validate([
            'jam_kerja' => ['required', 'integer', 'min:1', 'max:1000'],
        ], [
            'jam_kerja.required' => 'Jam kerja wajib diisi.',
            'jam_kerja.integer'  => 'Jam kerja harus bilangan bulat.',
            'jam_kerja.min'      => 'Jam kerja minimal 1.',
            'jam_kerja.max'      => 'Jam kerja maksimal 1000.',
        ]);

        Penugasan::ubahJam($pegawai, $proyek->id_proyek, $data['jam_kerja']);

        return redirect()->route('proyek.tim', $proyek->id_proyek)->with('sukses', 'Jam kerja berhasil diubah.');
    }

    public function timHapus(Proyek $proyek, int $pegawai)
    {
        Penugasan::hapus($pegawai, $proyek->id_proyek);

        return redirect()->route('proyek.tim', $proyek->id_proyek)->with('sukses', 'Anggota tim berhasil dihapus dari proyek.');
    }
}