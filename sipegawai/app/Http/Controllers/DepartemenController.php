<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class DepartemenController extends Controller
{
    private function aturan(?Departemen $departemen = null): array
    {
        return [
        'nama_dept' => [
            'required',
            'string',
            'max:50',
            Rule::unique('departemen', 'nama_dept')->ignore($departemen?->id_dept, 'id_dept'),
        ],
        'lokasi' => ['nullable', 'string', 'max:30'],
         ];
    }

    private function pesan(): array
    {
        return [
            'nama_dept.required' => 'Nama departemen wajib diisi.',
            'nama_dept.max'      => 'Nama departemen maksimal 50 karakter.',
            'nama_dept.unique'   => 'Nama departemen sudah ada.',
            'lokasi.max'         => 'Lokasi maksimal 30 karakter.',
        ];
    }

    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));

        return view('departemen.index', [
            'cari'          => $cari,
            'statistik'     => Departemen::statistik($cari),
            'tanpaPegawai'  => Departemen::tanpaPegawai(),
            'proyekAnggaran'=> Departemen::proyekAnggaran($cari),
        ]);
    }

    public function create()
    {
        return view('departemen.form', ['departemen' => null]);
    }

        public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        DB::transaction(function () use ($data) {
            DB::select("SELECT id_dept FROM departemen FOR UPDATE");
            $data['id_dept'] = Departemen::idBerikutnya();
            Departemen::create($data);
        });

        return redirect()->route('departemen')->with('sukses', 'Departemen berhasil ditambahkan.');
    }

    public function edit(Departemen $departemen)
    {
        return view('departemen.form', ['departemen' => $departemen]);
    }

    public function update(Request $request, Departemen $departemen)
    {
        $data = $request->validate($this->aturan($departemen), $this->pesan());
        $departemen->update($data);

        return redirect()->route('departemen')->with('sukses', 'Departemen berhasil diubah.');
    }

    public function destroy(Departemen $departemen)
    {
        // Cek manual dulu, supaya aman walaupun FK memakai CASCADE
        [$jmlPegawai, $jmlProyek] = Departemen::pemakaian($departemen->id_dept);

        if ($jmlPegawai > 0 || $jmlProyek > 0) {
            return redirect()->route('departemen')->with(
                'galat',
                "Departemen \"{$departemen->nama_dept}\" tidak bisa dihapus karena masih memiliki "
                . "{$jmlPegawai} pegawai dan {$jmlProyek} proyek."
            );
        }

        try {
            $departemen->delete();
        } catch (QueryException $e) {
            return redirect()->route('departemen')->with(
                'galat',
                'Departemen tidak bisa dihapus karena masih terhubung dengan data lain.'
            );
        }

        return redirect()->route('departemen')->with('sukses', 'Departemen berhasil dihapus.');
    }
}