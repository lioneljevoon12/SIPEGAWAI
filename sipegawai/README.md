# SiPegawai

Mini project Basis Data Lanjut, Kasus 5: sistem informasi kepegawaian.
Laravel 12, Bootstrap 5 (CDN), MySQL/MariaDB.

## Persyaratan

PHP 8.2+, Composer, MySQL/MariaDB (menyala), Git.

## Instalasi

Semua perintah dijalankan dari folder `sipegawai`.

```bash
git clone https://github.com/lioneljevoon12/SIPEGAWAI
cd SIPEGAWAI/sipegawai
composer install
copy .env.example .env      # Linux/macOS: cp .env.example .env
php artisan key:generate
```

Isi `DB_PASSWORD` di `.env` bila MySQL memakai password. Lalu impor database:

```bash
mysql -u root -e "source database/01_schema_dan_data.sql"
mysql -u root -e "source database/02_tambahan.sql"
```

## Menjalankan

```bash
php artisan serve
```

Buka http://127.0.0.1:8000. Aplikasi menampilkan halaman Pegawai.

Jangan commit `.env`. Bila data berantakan setelah uji coba, jalankan ulang file 01 lalu 02 untuk mereset.

## Halaman

| Halaman | Soal | Keterangan |
|---|---|---|
| Pegawai | 5a, 5e, 5g, 5j | Daftar, cari, filter, paginasi, CRUD |
| Struktur Organisasi | 5a, 5f | Bagan atasan-bawahan dan atasan dengan minimal 3 bawahan |
| Departemen | 5b, 5c, 5h | Statistik gaji, departemen tanpa pegawai, proyek dan anggaran, CRUD |
| Proyek | 5d, 5i | Daftar proyek, pegawai di lebih dari 2 proyek, CRUD, tim proyek |
| Penggajian | 5e, 5j | Pilih departemen dan persen, pratinjau, konfirmasi, update dalam transaksi, daftar anomali |

## Aturan yang dipenuhi

- Query laporan berupa raw SQL (`DB::select`) di model, tanpa subquery, semua input lewat binding `?`.
- DML lebih dari satu perintah dibungkus transaksi.
- CRUD memakai validasi server, notifikasi, modal konfirmasi hapus, dan pesan ramah saat terkena foreign key.
- Format Indonesia: `Rp7.650.000`, `13 Nov 2026`.
- Struktur tabel inti tidak diubah.

## Catatan penting

Hasil soal 5f sampai 5j pada dokumen latihan dihitung setelah kenaikan gaji 10% departemen Teknologi Informasi dijalankan **tepat satu kali** dari data awal. Jangan dijalankan dua kali; bila terlanjur, reset database.

Lembar pengujian ada di [docs/lembar-pengujian.md](../docs/lembar-pengujian.md).
