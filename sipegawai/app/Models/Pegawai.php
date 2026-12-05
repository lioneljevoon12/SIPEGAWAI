<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id_pegawai';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_pegawai', 'nama', 'jabatan', 'gaji', 'id_dept', 'id_atasan'];

    public static function daftar(string $cari, string $dept, int $limit, int $offset): array
    {
        $like = '%' . $cari . '%';

        return DB::select("
            SELECT v.id_pegawai, v.nama, v.jabatan, v.nama_dept, v.gaji,
                   IFNULL(a.nama, '-') AS atasan,
                   COUNT(pn.id_proyek) AS jumlah_proyek,
                   IF(v.gaji > a.gaji, 1, 0) AS gaji_lebih_besar
            FROM v_pegawai_dept v
            JOIN pegawai p ON v.id_pegawai = p.id_pegawai
            LEFT JOIN pegawai a ON p.id_atasan = a.id_pegawai
            LEFT JOIN penugasan pn ON p.id_pegawai = pn.id_pegawai
            WHERE (v.nama LIKE ? OR v.jabatan LIKE ?)
              AND (? = '' OR v.nama_dept = ?)
            GROUP BY v.id_pegawai, v.nama, v.jabatan, v.nama_dept, v.gaji, a.nama, a.gaji
            ORDER BY v.id_pegawai
            LIMIT ? OFFSET ?
        ", [$like, $like, $dept, $dept, $limit, $offset]);
    }

    public static function hitung(string $cari, string $dept): int
    {
        $like = '%' . $cari . '%';

        $hasil = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM v_pegawai_dept v
            WHERE (v.nama LIKE ? OR v.jabatan LIKE ?)
              AND (? = '' OR v.nama_dept = ?)
        ", [$like, $like, $dept, $dept]);

        return (int) $hasil->total;
    }
    public static function semuaHubungan(): array
    {
        // Soal 5a (id_pegawai dan id_atasan ditambahkan untuk membangun pohon)
        return DB::select("
            SELECT p.id_pegawai,
                p.id_atasan,
                p.nama AS pegawai,
                IFNULL(a.nama, '-') AS atasan
            FROM pegawai p
            LEFT JOIN pegawai a ON p.id_atasan = a.id_pegawai
            ORDER BY p.nama
        ");
    }

    public static function atasanBanyakBawahan(string $cari = ''): array
    {
        // Soal 5f
        return DB::select("
            SELECT a.nama AS atasan, COUNT(*) AS jumlah_bawahan
            FROM pegawai p
            JOIN pegawai a ON p.id_atasan = a.id_pegawai
            WHERE a.nama LIKE ?
            GROUP BY a.id_pegawai, a.nama
            HAVING COUNT(*) >= 3
        ", ['%' . $cari . '%']);
    }
}