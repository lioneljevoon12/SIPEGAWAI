<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Penugasan extends Model
{
    protected $table = 'penugasan';
    public $timestamps = false;
    public $incrementing = false;

    public static function lebihDariDuaProyek(string $cari = ''): array
    {
        // Soal 5i
        return DB::select("
            SELECT p.nama, COUNT(*) AS jumlah_proyek, SUM(pn.jam_kerja) AS total_jam
            FROM pegawai p
            JOIN penugasan pn ON p.id_pegawai = pn.id_pegawai
            WHERE p.nama LIKE ?
            GROUP BY p.id_pegawai, p.nama
            HAVING COUNT(*) > 2
        ", ['%' . $cari . '%']);
    }

    public static function tim(int $idProyek): array
    {
        return DB::select("
            SELECT p.id_pegawai, p.nama, p.jabatan, pn.jam_kerja
            FROM penugasan pn
            JOIN pegawai p ON pn.id_pegawai = p.id_pegawai
            WHERE pn.id_proyek = ?
            ORDER BY p.nama
        ", [$idProyek]);
    }

    public static function pegawaiBelumDitugaskan(int $idProyek): array
    {
        return DB::select("
            SELECT p.id_pegawai, p.nama
            FROM pegawai p
            LEFT JOIN penugasan pn
                   ON pn.id_pegawai = p.id_pegawai AND pn.id_proyek = ?
            WHERE pn.id_pegawai IS NULL
            ORDER BY p.nama
        ", [$idProyek]);
    }

    public static function ada(int $idPegawai, int $idProyek): bool
    {
        $r = DB::select(
            "SELECT 1 AS x FROM penugasan WHERE id_pegawai = ? AND id_proyek = ?",
            [$idPegawai, $idProyek]
        );
        return count($r) > 0;
    }

    public static function tambah(int $idPegawai, int $idProyek, int $jam): void
    {
        DB::insert(
            "INSERT INTO penugasan (id_pegawai, id_proyek, jam_kerja) VALUES (?, ?, ?)",
            [$idPegawai, $idProyek, $jam]
        );
    }

    public static function ubahJam(int $idPegawai, int $idProyek, int $jam): int
    {
        return DB::update(
            "UPDATE penugasan SET jam_kerja = ? WHERE id_pegawai = ? AND id_proyek = ?",
            [$jam, $idPegawai, $idProyek]
        );
    }

    public static function hapus(int $idPegawai, int $idProyek): int
    {
        return DB::delete(
            "DELETE FROM penugasan WHERE id_pegawai = ? AND id_proyek = ?",
            [$idPegawai, $idProyek]
        );
    }
}