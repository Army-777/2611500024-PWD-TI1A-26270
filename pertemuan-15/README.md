# PWD – Pertemuan 15 (DELETE melalui POST dan Integrasi CRUD)

## Identitas Pengembangan

- Nama mahasiswa: Army Steven Lubis
- NIM: 2611500024
- Program studi: Teknik Informatika (TI)
- Kelas: TI1A
- GitHub: Army-777

- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 15
- Topik: CRUD – DELETE melalui POST dan Persiapan UAS
- Direktori pengembangan: `pertemuan-15/`
- Baseline: Kode final P14

## Ruang Lingkup P15

Pengembangan P15 melanjutkan aplikasi P14 dengan menambahkan operasi DELETE pada tabel `tbl_kontak_2611500024` serta mengintegrasikan operasi CRUD.

Ruang lingkup pengembangan meliputi:

1. Penambahan formulir Delete pada halaman READ.
2. Pengiriman permintaan penghapusan menggunakan metode POST setelah konfirmasi pengguna.
3. Pemeriksaan metode HTTP dan validasi *primary key*.
4. Eksekusi DELETE menggunakan MySQLi *Prepared Statement* dengan kondisi WHERE berdasarkan *primary key*.
5. Penerapan PRG dan *flash message* berbasis session.
6. Integrasi dan pengujian CREATE, READ, UPDATE, dan DELETE pada satu tabel.
7. Identifikasi dan perbaikan galat serta pembaruan dokumentasi.
8. Pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE, READ, dan UPDATE dari P14 tetap dipertahankan. Pengelolaan data lebih dari satu tabel tidak termasuk dalam pembahasan P15.

## Catatan Tahapan Pengembangan

### Tahap A – Pendahuluan

- Posisi P15: Melanjutkan aplikasi P14 dengan menambahkan operasi DELETE dan mengintegrasikan CRUD.
- Fokus pengembangan: Penghapusan data melalui POST dan integrasi CRUD pada satu tabel.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P14

- Direktori sumber: `pertemuan-14/`
- Status aplikasi: Dapat dijalankan
- Fitur READ: Data berhasil ditampilkan
- Fitur CREATE: Berhasil
- Fitur UPDATE: Berhasil
- Fitur DELETE: Belum tersedia pada baseline P14.

**Catatan hasil pemeriksaan:**

Seluruh berkas aplikasi P14 (`index.php`, `fungsi.php`, `koneksi.php`, `script.js`, `style.css`, `hasil-P14.sql`, `README.md`, dan `img/foto-profil.jpg`) tersedia dan layanan Apache serta MySQL aktif. Akses ke `pertemuan-14/` menghasilkan HTTP 200 dengan 9 record awal ditampilkan di daftar kontak. Pengujian `CREATE` dengan data uji `Uji P15` menghasilkan redirect HTTP 302 ke `index.php#contact` dan pesan `"Data berhasil disimpan ke database."` (mendapat `id=11`). Pengujian `GET ?id=11` menampilkan data record pada formulir edit (`Data berhasil ditemukan.`), dan pengujian `UPDATE` mengubah data menjadi `Uji P15 Diubah` dengan redirect HTTP 302 serta pesan `"Perubahan data berhasil disimpan."` yang tampil di READ dan MySQL.

**Status pemeriksaan:** Berhasil

**Catatan kendala:** Tidak ada.

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Lokasi direktori proyek:**

`C:\laragon\www\PWD\2627o\ti1a\2611500024 - PWD- TI1A - 2627O\pertemuan-15\`

**Hasil pemeriksaan struktur direktori:**

- `index.php`: Tersedia
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `db-p14-db_pwd_2611500024.sql`: Tidak tersedia
- Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**

- Apache: Berjalan
- MySQL: Berjalan

**Alamat aplikasi P15:**

`http://localhost/PWD/2627o/ti1a/2611500024%20-%20PWD-%20TI1A%20-%202627O/pertemuan-15/`

**Hasil pengujian aplikasi:**

- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: Sesuai
- Penyajian data kontak: Data berhasil ditampilkan

**Catatan hasil pemeriksaan:**

Seluruh berkas aplikasi baseline P14 (`index.php`, `fungsi.php`, `koneksi.php`, `script.js`, `style.css`, dan `img/foto-profil.jpg`) berhasil disalin ke `pertemuan-15/` tanpa menyalin `README.md` maupun berkas SQL P14 (`hasil-P14.sql`). Layanan Apache dan MySQL berjalan normal, `php -l` untuk semua berkas PHP lulus tanpa galat, serta akses ke aplikasi P15 mengembalikan HTTP 200 dengan tampilan profil, navigasi, aset (`style.css`, `script.js`, `img/foto-profil.jpg`), dan 10 record data kontak tampil sesuai basis data.

**Status pemeriksaan:** Berhasil

**Catatan kendala:** Berkas SQL pada direktori acuan `pertemuan-14/` bernama `hasil-P14.sql` (bukan `db-p14-db_pwd_2611500024.sql`) dan tidak disalin ke `pertemuan-15/` sesuai petunjuk modul.

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_2611500024`
- Nama tabel: `tbl_kontak_2611500024`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: Ya
- Jumlah record saat pemeriksaan: 10
- Record yang tersedia untuk pengujian: 1, 2, 3, 4, 5, 6, 7, 8, 9, 11

**Hasil pemeriksaan:**

- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Struktur atribut sesuai: Ya
- Primary key dan `AUTO_INCREMENT` sesuai: Ya
- Record kontak tersedia: Ya

**Catatan hasil pemeriksaan:**

Basis data `db_pwd_2611500024` dan tabel `tbl_kontak_2611500024` tersedia dengan seluruh atribut (`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) sesuai struktur praktikum sebelumnya. Kolom `id` bertipe `INT` dengan `PRIMARY KEY` dan `AUTO_INCREMENT` (`AUTO_INCREMENT=12`), serta terdapat 10 record yang tersedia (`1, 2, 3, 4, 5, 6, 7, 8, 9, 11`).

**Status pemeriksaan:** Berhasil

**Catatan kendala:** Tidak ada.

### Tahap C – Memahami Konsep dan Alur Operasi DELETE

- Operasi: DELETE berdasarkan primary key (`id`).
- Metode pengiriman: POST setelah konfirmasi pengguna.
- Pemrosesan: Validasi primary key dan MySQLi Prepared Statement.
- Penanganan hasil: PRG dan flash message berbasis session.
- Tujuan penghapusan: Satu record pada tabel `tbl_kontak_2611500024`.
- Perubahan kode: Belum dilakukan pada tahap ini.
- Status: Alur operasi DELETE telah dipahami.

### D.1 Menambahkan Aksi DELETE

- Berkas: `index.php`
- Lokasi: Pemeriksaan daftar aksi formulir POST.
- Aksi yang diizinkan: `tambah`, `update`, dan `hapus`.
- Status: Selesai.

### D.2 Validasi Primary Key DELETE

- Berkas: `index.php`
- Variabel: `$idInput` dan `$idHapus`.
- Validasi: `FILTER_VALIDATE_INT` dengan minimum `1`.
- Status: Kode validasi telah ditambahkan.
- Pengujian fungsional: Dilakukan pada tahap G.

### E. Menjalankan Operasi DELETE

- Berkas: `index.php`
- Kueri: `DELETE FROM tbl_kontak_2611500024 WHERE id = ?`.
- Pemrosesan: MySQLi Prepared Statement.
- Parameter: `$idHapus` dengan tipe integer.
- Pemeriksaan hasil: `mysqli_stmt_affected_rows()`.
- Penanganan hasil: Pesan keberhasilan atau kesalahan melalui session.
- Penutupan statement: `mysqli_stmt_close()`.
- Pengujian fungsional: Dilakukan pada tahap G.
- Status: Kode DELETE telah ditambahkan.

### F. Menerapkan PRG dan Flash Message

- Pengalihan: `index.php#contact` setelah pemrosesan DELETE.
- Pola: Post-Redirect-Get (PRG).
- Pesan: Keberhasilan dan kesalahan melalui session.
- Penampilan pesan: Menggunakan mekanisme flash message P14.
- Pengujian fungsional: Dilakukan pada tahap G.
- Status: Pemeriksaan kode selesai.

### G. Menambahkan Formulir DELETE

- Berkas: `index.php` dan `style.css`.
- Formulir: POST dengan nilai `aksi` dan `id`.
- Konfirmasi: JavaScript `confirm()`.
- Tampilan: Tombol Edit dan Delete pada setiap record.
- Pengujian pembatalan penghapusan: Berhasil.
- Pengujian penghapusan dan pesan flash: Berhasil.
- Pemeriksaan data setelah halaman dimuat ulang: Berhasil.
- Status: Selesai.

### H. Persiapan UAS

- Ruang lingkup: Pengembangan aplikasi CRUD satu tabel.
- Materi: HTML, CSS, PHP, MySQLi, validasi, session, PRG, dan Git/GitHub.
- Durasi UAS: 100 menit.
- Lingkungan pengerjaan: Laragon dan localhost.
- Pengumpulan: Repositori GitHub dan LMS.
- Status: Persiapan teknis dan materi telah diperiksa.

### I. Penugasan Pertemuan 15 dan Ringkasan Hasil Akhir

**Ringkasan penerapan P15:**

1. Formulir penghapusan berbasis `POST` (`aksi="hapus"` dan `id`) ditambahkan pada setiap record di halaman READ (`index.php`).
2. Konfirmasi JavaScript `confirm('Apakah Anda yakin ingin menghapus data ini?')` dijalankan sebelum pengiriman formulir DELETE.
3. Validasi *primary key* (`id`) dilakukan pada sisi peladen menggunakan `FILTER_VALIDATE_INT` dengan batas minimum `1` ke dalam `$idHapus`.
4. Eksekusi `DELETE FROM tbl_kontak_2611500024 WHERE id = ?` dijalankan menggunakan MySQLi *Prepared Statement* (`mysqli_prepare`, `mysqli_stmt_bind_param`, `mysqli_stmt_execute`, `mysqli_stmt_affected_rows`, `mysqli_stmt_close`).
5. Pola PRG (`header("Location: index.php#contact"); exit;`) dan *flash message* berbasis session diterapkan untuk pesan keberhasilan maupun kesalahan.
6. Pengaturan CSS ditambahkan pada `style.css` untuk menyejajarkan tombol `.btn-edit` dan `.btn-delete` di dalam `.aksi-data`.

**Hasil pengujian fitur lama dan operasi DELETE pada `localhost`:**

- **Validasi aksi dan *primary key* DELETE:** Pengujian `POST` dengan `aksi=hapus` dan `id=0`, `id=-5`, serta `id=abc` melakukan redirect 302 ke `index.php#contact` dan menampilkan `"ID data tidak valid. Penghapusan tidak dapat dilakukan."`; `id=9999` menampilkan `"Data tidak ditemukan atau tidak ada data yang dihapus."`; `aksi=salah` menampilkan `"Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan."` dan memblokir formulir sementara.
- **Pengujian peramban (`Cancel`, `OK`, PRG, dan persistensi):** Pada `pertemuan-15/`, tombol `Edit` dan `Delete` tampil sejajar dengan tinggi 36px. Memilih *Cancel* pada dialog `confirm()` untuk record uji `id=11` mempertahankan record tersebut; memilih *OK* menghapus record `id=11`, mengalihkan ke `index.php#contact`, menampilkan `"Data berhasil dihapus."`, serta tetap terhapus tanpa mengulang *flash message* setelah halaman dimuat ulang.
- **Integrasi fitur lama dan baru (`CREATE`, `READ`, `UPDATE`, `DELETE`):** Pengujian lengkap pada `pertemuan-15/` berhasil membuat data uji baru `id=12` (`"Data berhasil disimpan ke database."`), menampilkannya pada mode edit (`?id=12`, `"Data berhasil ditemukan."`), memperbarui data (`"Perubahan data berhasil disimpan."`), dan menghapus kembali `id=12` (`"Data berhasil dihapus."`) sehingga menyisakan 9 record (`id` `1`–`9`) di MySQL.

**Ekspor dan verifikasi basis data:**

- Ekspor dijalankan setelah seluruh pengujian selesai ke `pertemuan-15/db_pwd_2611500024.sql` menggunakan `mysqldump -uroot --single-transaction --skip-dump-date --complete-insert --skip-extended-insert --default-character-set=utf8mb4 db_pwd_2611500024`.
- Verifikasi impor ke basis data sementara `db_uji_ekspor_p15` menghasilkan `CHECKSUM TABLE` identik (`3351819092`), jumlah baris sama (`9` baris untuk `id` `1`–`9`), dan indeks `PRIMARY KEY` pada `id` sesuai, lalu basis data sementara dihapus kembali (`DROP DATABASE db_uji_ekspor_p15`).

**Pemeriksaan akhir dan batasan:**

- Seluruh berkas PHP (`index.php`, `koneksi.php`, `fungsi.php`) lulus `php -l` tanpa galat, halaman utama dan aset mengembalikan HTTP 200 tanpa pesan error/warning PHP, tidak ada kode uji sementara aktif, dan berkas pada direktori `pertemuan-14/` tetap utuh.
- Pengembangan P15 dibatasi pada satu tabel (`tbl_kontak_2611500024`) dan mempertahankan operasi `CREATE`, `READ`, dan `UPDATE` dari baseline P14.

**Cara menjalankan:**

1. Jalankan layanan Apache dan MySQL pada Laragon.
2. Impor berkas `pertemuan-15/db_pwd_2611500024.sql` ke basis data `db_pwd_2611500024` jika basis data atau tabel belum tersedia.
3. Buka `http://localhost/PWD/2627o/ti1a/2611500024%20-%20PWD-%20TI1A%20-%202627O/pertemuan-15/` melalui peramban.