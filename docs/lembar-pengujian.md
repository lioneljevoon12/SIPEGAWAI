# Lembar Pengujian SiPegawai

Kondisi uji: database direset (file 01 dan 02), lalu kenaikan gaji 10% departemen Teknologi Informasi dijalankan satu kali lewat halaman Penggajian (5 pegawai diperbarui).

| Soal | Halaman | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|
| 5a | Struktur Organisasi, Pegawai | Bagan Hartono sebagai puncak, daftar pegawai dengan atasan | Sesuai | Lulus |
| 5b | Departemen | TI rata-rata Rp16.170.000 (tertinggi Rp27.500.000, terendah Rp9.350.000); Keuangan rata-rata Rp10.750.000 (Rp14.000.000 / Rp7.500.000); Legal dan Pemasaran tidak muncul | Sesuai | Lulus |
| 5c | Departemen | Legal | Sesuai | Lulus |
| 5d | Proyek | Sistem ERP 4 pegawai 310 jam; Aplikasi Mobile 2 / 170; Audit Internal 1 / 110; Kampanye Digital 2 / 110 | Sesuai | Lulus |
| 5e | Penggajian | Pratinjau, konfirmasi, jumlah baris diubah ditampilkan, daftar dimuat ulang | "5 pegawai diperbarui" | Lulus |
| 5f | Struktur Organisasi | Hartono 3 bawahan, Wulan 3 bawahan | Sesuai | Lulus |
| 5g | Pegawai | Hartono dan Yusuf tanpa proyek | Sesuai | Lulus |
| 5h | Departemen | TI 2 proyek, Keuangan 1, Pemasaran 1, Legal 0 | Sesuai | Lulus |
| 5i | Proyek | Rudi, 3 proyek, 240 jam | Sesuai | Lulus |
| 5j | Penggajian, Pegawai | Doni (Rp17.600.000) lebih besar dari Wulan (Rp16.500.000) | Sesuai | Lulus |

## Pengujian tambahan

| Kasus | Hasil |
|---|---|
| Persen negatif atau departemen tidak ada di Penggajian | Ditolak dengan pesan validasi |
| Hapus departemen yang masih punya pegawai atau proyek | Pesan ramah, data tidak terhapus |
| Route `/cek-db` | 404 (sudah dihapus) |
