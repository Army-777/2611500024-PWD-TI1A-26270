# PWD – Pertemuan 14 (UPDATE II)

## Identitas Pengembangan

- Nama: Army Steven Lubis
- NIM: 2611500024
- Program Studi: Teknik Informatika (TI)
- Kelas: TI1A
- Mata Kuliah: Pemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan-14/`
- Baseline: Kode final P13

## A. Ruang Lingkup P14

Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_2611500024`.

Ruang lingkup pengembangan meliputi:

1. Pemrosesan formulir edit menggunakan metode POST.
2. Validasi primary key dan data masukan di sisi peladen.
3. Normalisasi masukan sebelum penyimpanan.
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
5. Penerapan PRG dan flash message berbasis session.
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. Pengujian UPDATE dan verifikasi hasil melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan P14.

## B. Pemeriksaan Lingkungan Pengembangan

### B.1 Struktur Direktori

Direktori proyek: `pertemuan-14/`

Berkas proyek:
- `index.php`
- `fungsi.php`
- `koneksi.php`
- `script.js`
- `style.css`
- `README.md`

### B.2 Lingkungan Pengembangan

- Sistem operasi: Windows
- Web server: Apache
- Database server: MySQL
- Local server: Laragon
- Editor kode: Visual Studio Code
- Pengelola database: phpMyAdmin

### B.3 Pemeriksaan Aplikasi

- Halaman utama: Berhasil diakses.
- Tampilan profil dan navigasi: Tersedia.
- Formulir kontak: Berhasil ditampilkan.
- Data kontak: Berhasil ditampilkan.
- Formulir edit: Berhasil menampilkan data lama.

**Status pemeriksaan:** Berhasil.

## C. Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_2611500024`
- Nama tabel: `tbl_kontak_2611500024`
- Primary key: `id`
- Tipe data primary key: `INT`
- AUTO_INCREMENT: Digunakan.

Basis data digunakan untuk menyimpan data kontak yang dimasukkan dan diperbarui melalui aplikasi P14.

## D. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data

Materi yang dipelajari:

1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post-Redirect-Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.

**Status pembelajaran:** Selesai.

## E. Implementasi Formulir Edit

Pengembangan dilakukan pada berkas `index.php`.

Implementasi meliputi:

- Mengaktifkan pengiriman formulir menggunakan metode POST.
- Menambahkan input tersembunyi `aksi`.
- Menambahkan input tersembunyi `id` pada mode edit.
- Memisahkan aksi formulir tambah dan edit.
- Menampilkan data lama pada formulir edit.
- Menyediakan tombol Simpan Perubahan.
- Menyediakan tautan Batal untuk kembali ke halaman utama.

**Hasil pengujian:**
- Formulir edit berhasil ditampilkan.
- Data lama berhasil dimuat.
- Tombol Batal tersedia.

**Status:** Berhasil.

## F. Implementasi Validasi dan Normalisasi Data

Validasi dilakukan pada sisi peladen menggunakan PHP.

Data yang divalidasi meliputi:

- Nama.
- Email.
- Semester.
- Tanggal.
- Jenis pesan.
- Minat.
- Program studi.
- Pesan.

Normalisasi data dilakukan menggunakan fungsi seperti `trim()`. Pilihan checkbox minat dibatasi pada nilai yang diperbolehkan.

Nilai masukan yang mengalami kesalahan validasi disimpan menggunakan session agar dapat ditampilkan kembali pada formulir.

**Status implementasi:** Selesai.

## G. Implementasi Proses UPDATE

Proses UPDATE dilakukan menggunakan MySQLi Prepared Statement.

Tahapan proses:

1. Memeriksa aksi formulir UPDATE.
2. Memvalidasi primary key.
3. Memeriksa keberadaan record.
4. Menyusun kueri UPDATE.
5. Menyiapkan statement menggunakan `mysqli_prepare()`.
6. Mengikat parameter menggunakan `mysqli_stmt_bind_param()`.
7. Menjalankan kueri menggunakan `mysqli_stmt_execute()`.
8. Menangani hasil proses dan menutup statement.

Tabel yang digunakan: `tbl_kontak_2611500024`.

**Status implementasi:** Selesai.

## H. Penerapan PRG dan Flash Message

Pola Post-Redirect-Get (PRG) diterapkan untuk menghindari pengiriman ulang formulir ketika halaman dimuat ulang.

Pesan pemberitahuan disimpan melalui session dan ditampilkan setelah redirect.

Implementasi meliputi:
- Redirect menggunakan `header()`.
- Penghentian proses menggunakan `exit`.
- Pesan keberhasilan.
- Pesan kesalahan.
- Pemertahanan nilai formulir ketika terjadi kegagalan.

**Status implementasi:** Selesai.

## I. Pengujian Pemertahanan Nilai Formulir

Kode P14 menyediakan mekanisme penyimpanan dan pengambilan nilai masukan melalui session ketika validasi atau proses UPDATE mengalami kegagalan.

**Status implementasi:** Selesai.

## J. Hasil Pengujian Aplikasi P14

### J.1 Pengujian Formulir Edit

- Formulir edit dapat dibuka.
- Data lama berhasil ditampilkan.
- Tombol Batal tersedia.

**Hasil:** Berhasil.

### J.2 Pengujian UPDATE

- Data kontak berhasil diubah.
- Pesan keberhasilan ditampilkan.
- Perubahan berhasil disimpan ke basis data.

Pesan yang ditampilkan:

`Perubahan data kontak berhasil disimpan.`

**Hasil:** Berhasil.

### J.3 Verifikasi UPDATE melalui READ

- Data yang telah diperbarui tampil pada daftar kontak.
- Perubahan data dapat dilihat kembali setelah proses penyimpanan.

**Hasil:** Berhasil.

### J.4 Pengujian CREATE

- Formulir tambah dapat digunakan.
- Data kontak baru berhasil ditambahkan.
- Data baru berhasil ditampilkan pada daftar kontak.

**Hasil:** Berhasil.

## K. Kesimpulan

Pengembangan aplikasi Pemrograman Web Dasar Pertemuan 14 telah berhasil dilakukan dengan menambahkan fitur UPDATE untuk mengubah data kontak yang tersimpan di basis data.

Fitur CREATE dan READ dari P13 tetap dipertahankan. Pengujian formulir edit, tombol Batal, penyimpanan perubahan, verifikasi data melalui READ, dan penambahan data baru telah berhasil dilakukan.

Dengan demikian, pengembangan P14 telah menyelesaikan implementasi dan pengujian dasar fitur UPDATE II.

## L. Informasi GitHub

- Username GitHub: `Army-777`
- Repository: `2611500024-PWD-TI1A-26270`

Repository:
https://github.com/Army-777/2611500024-PWD-TI1A-26270