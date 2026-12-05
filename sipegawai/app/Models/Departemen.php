<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Departemen extends Model
{
    protected $table = 'departemen';
    protected $primaryKey = 'id_dept';
    public $incrementing = false;
    public $timestamps = false;

   protected $fillable = ['id_dept', 'nama_dept', 'lokasi'];

    public static function semua(): array
    {
        return DB::select('SELECT id_dept, nama_dept FROM departemen ORDER BY nama_dept');
    }
     public function getRouteKeyName()
    {
        return 'id_dept';
    }

    public static function statistik(string $cari = ''): array
    {
        // Soal 5b
        return DB::select("
            SELECT d.nama_dept,
                   ROUND(AVG(p.gaji)) AS rata_gaji,
                   MAX(p.gaji) AS gaji_tertinggi,
                   MIN(p.gaji) AS gaji_terendah
            FROM departemen d
            JOIN pegawai p ON d.id_dept = p.id_dept
            WHERE d.nama_dept LIKE ?
            GROUP BY d.id_dept, d.nama_dept
            HAVING AVG(p.gaji) > 8000000
        ", ['%' . $cari . '%']);
    }

    public static function tanpaPegawai(): array
    {
        // Soal 5c
        return DB::select("
            SELECT d.nama_dept
            FROM departemen d
            LEFT JOIN pegawai p ON d.id_dept = p.id_dept
            WHERE p.id_pegawai IS NULL
        ");
    }

    public static function proyekAnggaran(string $cari = ''): array
    {
        // Soal 5h (id_dept ditambahkan hanya untuk tombol Ubah/Hapus)
        return DB::select("
            SELECT d.id_dept,
                   d.nama_dept,
                   COUNT(pr.id_proyek) AS jumlah_proyek,
                   IFNULL(SUM(pr.anggaran), 0) AS total_anggaran
            FROM departemen d
            LEFT JOIN proyek pr ON d.id_dept = pr.id_dept
            WHERE d.nama_dept LIKE ?
            GROUP BY d.id_dept, d.nama_dept
            ORDER BY d.id_dept
        ", ['%' . $cari . '%']);
    }
    // id_dept bukan AUTO_INCREMENT, jadi ID berikutnya dihitung manual
    public static function idBerikutnya(): int
    {
        $r = DB::select("SELECT IFNULL(MAX(id_dept), 0) + 1 AS id FROM departemen");
        return (int) $r[0]->id;
    }
    // Dipakai sebelum hapus: kembalikan jumlah pegawai dan proyek yang masih terkait
    public static function pemakaian(int $id): array
    {
        $pegawai = DB::select("SELECT COUNT(*) AS n FROM pegawai WHERE id_dept = ?", [$id]);
        $proyek  = DB::select("SELECT COUNT(*) AS n FROM proyek WHERE id_dept = ?", [$id]);
        return [(int) $pegawai[0]->n, (int) $proyek[0]->n];
    }
}