<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Pegawai;
use Illuminate\Database\QueryException;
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

    public function create()
    {
        return $this->tampilForm(null);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['id_pegawai'] = ((int) Pegawai::max('id_pegawai')) + 1;

        Pegawai::create($data);

        return redirect('/pegawai')->with('sukses', 'Pegawai berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return $this->tampilForm(Pegawai::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $data = $this->validasi($request, $id);

        $pegawai->update($data);

        return redirect('/pegawai')->with('sukses', 'Data pegawai berhasil diubah.');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        try {
            $pegawai->delete();
        } catch (QueryException $e) {
            return redirect('/pegawai')->with('galat', 'Pegawai ini tidak dapat dihapus karena masih memiliki bawahan atau penugasan proyek.');
        }

        return redirect('/pegawai')->with('sukses', 'Pegawai berhasil dihapus.');
    }

    private function tampilForm($pegawai)
    {
        return view('pegawai.form', [
            'pegawai' => $pegawai,
            'departemen' => Departemen::orderBy('nama_dept')->get(),
            'atasan' => Pegawai::orderBy('nama')->get(),
        ]);
    }

    private function validasi(Request $request, $id = null): array
    {
        $aturanAtasan = ['nullable', 'exists:pegawai,id_pegawai'];
        if ($id !== null) {
            $aturanAtasan[] = 'not_in:' . $id;
        }

        return $request->validate([
            'nama' => 'required|max:50',
            'jabatan' => 'nullable|max:30',
            'gaji' => 'required|numeric|min:0|max:9999999999',
            'id_dept' => 'required|exists:departemen,id_dept',
            'id_atasan' => $aturanAtasan,
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 50 karakter.',
            'jabatan.max' => 'Jabatan maksimal 30 karakter.',
            'gaji.required' => 'Gaji wajib diisi.',
            'gaji.numeric' => 'Gaji harus berupa angka.',
            'gaji.min' => 'Gaji tidak boleh negatif.',
            'gaji.max' => 'Gaji terlalu besar.',
            'id_dept.required' => 'Departemen wajib dipilih.',
            'id_dept.exists' => 'Departemen tidak ditemukan.',
            'id_atasan.exists' => 'Atasan harus pegawai yang sudah terdaftar.',
            'id_atasan.not_in' => 'Pegawai tidak boleh menjadi atasan dirinya sendiri.',
        ]);
    }
}