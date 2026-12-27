# PWD – Pertemuan 15 (DELETE melalui POST dan Integrasi CRUD)

## Identitas Pengembangan

- Nama: Army Steven Lubis
- NIM: 2611500024
- Program Studi: Teknik Informatika (TI)
- Kelas: TI1A
- Mata Kuliah: Pemrograman Web Dasar
- Pertemuan: 15
- Topik: CRUD – DELETE melalui POST dan Persiapan UAS
- Direktori pengembangan: `pertemuan-15/`
- Baseline: Kode final P14

## Ruang Lingkup P15

1. Formulir Delete pada setiap record di halaman READ.
2. Penghapusan melalui POST setelah konfirmasi pengguna.
3. Pemeriksaan metode HTTP dan validasi primary key.
4. DELETE dengan MySQLi Prepared Statement (`WHERE id = ?`).
5. PRG dan flash message berbasis session.
6. Integrasi dan pengujian CREATE, READ, UPDATE, DELETE pada satu tabel.
7. Perbaikan galat, dokumentasi, dan Git/GitHub.

Pengelolaan data lebih dari satu tabel tidak termasuk dalam P15.

## Pemeriksaan Awal

- Artefak P14 (READ, CREATE, UPDATE): Belum diuji
- Struktur direktori, Apache, dan MySQL: Belum diuji
- Basis data `db_pwd_2611500024`, tabel `tbl_kontak_2611500024`: Belum diperiksa
- Jumlah record dan ID untuk pengujian: Belum diisi

## Catatan Tahapan Pengembangan

- A. Pendahuluan: P15 menambahkan DELETE pada aplikasi P14.
- C. Alur DELETE: READ → tombol Delete → konfirmasi → POST → validasi ID → DELETE → PRG/flash message → READ.
- D.1 Aksi: `tambah`, `update`, dan `hapus` diizinkan di `index.php`.
- D.2 Validasi: `$idHapus` dengan `FILTER_VALIDATE_INT`, minimum 1.
- E. Eksekusi: prepared statement, parameter integer, hasil diperiksa dengan `mysqli_stmt_affected_rows()`.
- F. PRG: redirect ke `index.php#contact`, pesan melalui `$_SESSION["flash_message"]`.
- G. Tampilan: formulir Delete di `index.php`, tombol Edit dan Delete di `style.css`.

## Hasil Pengujian

| Pengujian | Hasil |
|---|---|
| Batal pada konfirmasi (data tetap ada) | Belum diuji |
| OK pada konfirmasi (muncul "Data berhasil dihapus.") | Belum diuji |
| Data terhapus tidak tampil di daftar | Belum diuji |
| Data tetap hilang setelah halaman dimuat ulang | Belum diuji |
| Validasi ID tidak valid | Belum diuji |
| CREATE | Belum diuji |
| READ | Belum diuji |
| UPDATE | Belum diuji |

## Persiapan UAS

- Ruang lingkup: aplikasi CRUD satu tabel.
- Materi: HTML, CSS, PHP, MySQLi, validasi, session, PRG, dan Git/GitHub.
- Durasi: 100 menit, Laragon dan localhost.
- Pengumpulan: repositori GitHub dan LMS.
- Status kesiapan: Belum diperiksa

## Informasi GitHub

- Username: `Army-777`
- Repository: https://github.com/Army-777/2611500024-PWD-TI1A-26270
