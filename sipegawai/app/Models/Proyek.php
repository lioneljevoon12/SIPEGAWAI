<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Proyek extends Model
{
    protected $table = 'proyek';
    protected $primaryKey = 'id_proyek';
    public $timestamps = false;
    public $incrementing = false;

    // Tambahkan kolom lain kalau ada (mis. 'tgl_mulai')
    protected $fillable = ['id_proyek', 'nama_proyek', 'id_dept','anggaran'];

    public function getRouteKeyName()
    {
        return 'id_proyek';
    }

    public static function daftar(string $cari = ''): array
    {
        // Soal 5d (id_proyek ditambahkan hanya untuk tombol aksi)
        return DB::select("
            SELECT pr.id_proyek,
                   pr.nama_proyek,
                   COUNT(*) AS jumlah_pegawai,
                   SUM(pn.jam_kerja) AS total_jam
            FROM proyek pr
            JOIN penugasan pn ON pr.id_proyek = pn.id_proyek
            WHERE pr.nama_proyek LIKE ?
            GROUP BY pr.id_proyek, pr.nama_proyek
            ORDER BY total_jam DESC
        ", ['%' . $cari . '%']);
    }

    // Proyek tanpa penugasan tidak muncul di 5d (JOIN), jadi daftar kelola terpisah
    public static function semua(string $cari = ''): array
    {
        return DB::select("
            SELECT pr.id_proyek, pr.nama_proyek, pr.anggaran, d.nama_dept
            FROM proyek pr
            LEFT JOIN departemen d ON pr.id_dept = d.id_dept
            WHERE pr.nama_proyek LIKE ?
            ORDER BY pr.id_proyek
        ", ['%' . $cari . '%']);
    }

    public static function idBerikutnya(): int
    {
        $r = DB::select("SELECT IFNULL(MAX(id_proyek), 0) + 1 AS id FROM proyek");
        return (int) $r[0]->id;
    }

    public static function jumlahPenugasan(int $id): int
    {
        $r = DB::select("SELECT COUNT(*) AS n FROM penugasan WHERE id_proyek = ?", [$id]);
        return (int) $r[0]->n;
    }
}