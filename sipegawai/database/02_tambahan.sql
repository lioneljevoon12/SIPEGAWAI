USE db_kepegawaian;

CREATE OR REPLACE VIEW v_pegawai_dept AS
SELECT p.nama, p.jabatan, p.gaji, d.nama_dept, p.id_pegawai
FROM pegawai p
JOIN departemen d ON p.id_dept = d.id_dept;