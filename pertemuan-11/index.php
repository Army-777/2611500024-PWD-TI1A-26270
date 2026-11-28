
<?php
require_once("fungsi.php");
require_once("koneksi.php"); // P11

// Memastikan session aktif.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// P11: Memastikan koneksi database.
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// P11: Memilih database milik sendiri.
if (!mysqli_select_db($koneksi, "db_pwd_2611500024")) {
    die("Database tidak ditemukan: " . mysqli_error($koneksi));
}

// P11: Mengatur karakter database.
mysqli_set_charset($koneksi, "utf8mb4");

// P11: Mengambil data kontak dari database (READ).
$sql = "SELECT * FROM tbl_kontak_2611500024";
$hasil = mysqli_query($koneksi, $sql);

// P11: Memeriksa keberhasilan query SELECT.
if (!$hasil) {
    die("Kueri SELECT gagal: " . mysqli_error($koneksi));
}

// P11: Mengambil hasil query sebagai array asosiatif.
$dataKontak = [];

while ($baris = mysqli_fetch_assoc($hasil)) {
    $dataKontak[] = $baris;
}

// P7: Memproses data formulir dan menyimpannya ke dalam session.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim((string) ($_POST["nama"] ?? ""));
    $email = trim((string) ($_POST["email"] ?? ""));
    $semesterForm = trim((string) ($_POST["semester"] ?? ""));
    $tanggal = trim((string) ($_POST["tanggal"] ?? ""));
    $jenisPesan = trim((string) ($_POST["jenis_pesan"] ?? ""));
    $minat = $_POST["minat"] ?? [];
    $prodi = trim((string) ($_POST["prodi"] ?? ""));
    $pesan = trim((string) ($_POST["pesan"] ?? ""));

    // Memastikan checkbox berbentuk array.
    if (!is_array($minat)) {
        $minat = [];
    }

    // P9: Menyimpan data formulir ke dalam session.
    $_SESSION["form_data"] = [
        "nama" => $nama,
        "email" => $email,
        "semester" => $semesterForm,
        "tanggal" => $tanggal,
        "jenis_pesan" => $jenisPesan,
        "minat" => $minat,
        "prodi" => $prodi,
        "pesan" => $pesan,
    ];

    // PRG: Mencegah pengiriman POST berulang.
    header("Location: index.php#contact");
    exit;
}

// Identitas mahasiswa.
$nim = "2611500024";
$namaMahasiswa = "Army Steven Lubis";
$programStudi = "TI";
$tahunAkademik = "2026/2027";

$semester = 4;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";

// Ganti dengan username GitHub milik sendiri.
const PROFIL_GITHUB = "username-github-kamu";

// Bagian 2: Operator.
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;

$semesterValid = $semester >= 1 && $semester <= $batasSemester;

$statusSemester = ($semesterValid && $statusAktif)
    ? "Sesuai rentang"
    : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else.
if ($semester < 3) {
    $keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
    $keteranganSemester = "Semester menengah";
} else {
    $keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI")
    ? "Sistem Informasi"
    : (($programStudi == "TI")
        ? "Teknik Informatika"
        : "Lainnya");

// Bagian 4: Percabangan switch-case-default.
switch ($programStudi) {
    case "SI":
        $fokusProgramStudi = "Sistem informasi dan proses bisnis";
        break;

    case "TI":
        $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
        break;

    default:
        $fokusProgramStudi = "Belum ditentukan";
}

// P9: Larik terindeks.
$teknologiWeb = [
    "HTML",
    "CSS",
    "JavaScript",
    "PHP",
    "MySQL"
];
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Profil Mahasiswa - Army Steven Lubis</title>

    <link rel="stylesheet" href="style.css" />
</head>

<body>

    <header>
        <div class="header-top">

            <h1>Profil Mahasiswa</h1>

            <button
                class="nav-toggle"
                id="navToggle"
                type="button"
                aria-label="Buka navigasi"
                aria-controls="navMenu"
                aria-expanded="false">
                &#9776;
            </button>

        </div>

        <nav>
            <ul id="navMenu">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <!-- BAGIAN BERANDA -->

        <section id="home">

            <h2>Selamat Datang</h2>

            <p>
                Halo, saya <?= tebal($namaMahasiswa); ?>.
                Saya sedang mempelajari mata kuliah
                <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong>
                pada tahun akademik
                <?= bersihkan($tahunAkademik); ?>.
            </p>

            <img
                src="img/foto-profil.jpg"
                alt="Foto profil Army Steven Lubis" />

        </section>

        <!-- BAGIAN TENTANG SAYA -->

        <section id="about">

            <h2>Tentang Saya</h2>

            <article>

                <h3>Profil Singkat</h3>

                <p>
                    Nama: <?= bersihkan($namaMahasiswa); ?>
                </p>

                <p>
                    NIM: <?= bersihkan($nim); ?>
                </p>

                <p>
                    Program Studi:
                    <?= bersihkan($namaProdi . " (" . $programStudi . ")"); ?>
                </p>

                <p>
                    Fokus program studi:
                    <?= bersihkan($fokusProgramStudi); ?>
                </p>

                <p>
                    Status mahasiswa:
                    <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?>
                </p>

                <p>
                    Semester:
                    <?= bersihkan($semester . " (" . $keteranganSemester . ")"); ?>
                </p>

                <p>
                    Sisa semester hingga batas:
                    <?= bersihkan($sisaSemester); ?>
                </p>

                <p>
                    Pemeriksaan rentang semester:
                    <?= bersihkan($statusSemester); ?>
                </p>

                <p>
                    IPK:
                    <?= number_format($ipk, 2, ',', '.'); ?>
                </p>

                <p>
                    Catatan tambahan:
                    <?= $catatanTambahan === null
                        ? "Belum ada"
                        : bersihkan($catatanTambahan); ?>
                </p>

                <!-- PERULANGAN FOR -->

                <h3>Target Belajar (Perulangan for)</h3>

                <ol>

                    <?php
                    for ($i = 1; $i <= 5; $i++) {

                        echo "<li>Target belajar ke-" . $i . ": ";

                        switch ($i) {

                            case 1:
                                echo "Memahami sintaks dasar PHP.";
                                break;

                            case 2:
                                echo "Menggunakan variabel dan konstanta.";
                                break;

                            case 3:
                                echo "Menerapkan operator dan percabangan.";
                                break;

                            case 4:
                                echo "Menggunakan perulangan for dan while.";
                                break;

                            default:
                                echo "Belum dipetakan";
                                break;
                        }

                        echo "</li>";
                    }
                    ?>

                </ol>

                <!-- TEKNOLOGI WEB -->

                <h3>Teknologi Web yang Dipelajari</h3>

                <p>
                    Teknologi pertama yang dipelajari:
                    <?= bersihkan($teknologiWeb[0]); ?>
                </p>

                <p>Daftar teknologi yang dipelajari:</p>

                <ul>

                    <?php foreach ($teknologiWeb as $teknologi): ?>

                        <li><?= bersihkan($teknologi); ?></li>

                    <?php endforeach; ?>

                </ul>

                <!-- PERULANGAN WHILE -->

                <h3>Semester (Perulangan while):</h3>

                <ol>

                    <?php
                    $nomorSemester = 1;

                    while ($nomorSemester <= 3) {

                        echo "<li>Semester " . $nomorSemester . "</li>";

                        $nomorSemester++;
                    }
                    ?>

                </ol>

            </article>

        </section>

        <!-- BAGIAN KONTAK -->

        <section id="contact">

            <h2>Kontak</h2>

            <p>
                Kunjungi
                <a
                    target="_blank"
                    rel="noopener noreferrer"
                    href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">
                    profil GitHub saya
                </a>.
            </p>

            <!-- FORMULIR KONTAK -->

            <form
                id="contactForm"
                class="js-contact-form"
                data-validation="contact"
                action="index.php"
                method="post"
                novalidate>

                <div class="form-group">

                    <label for="nama">Nama Lengkap</label><br />

                    <input
                        class="input-form"
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        minlength="3"
                        maxlength="50"
                        required />

                </div>

                <div class="form-group">

                    <label for="email">Email</label><br />

                    <input
                        class="input-form"
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        required />

                </div>

                <div class="form-group">

                    <label for="semester">Semester</label><br />

                    <input
                        class="input-form"
                        type="number"
                        id="semester"
                        name="semester"
                        min="1"
                        max="14"
                        required />

                </div>

                <div class="form-group">

                    <label for="tanggal">Tanggal Kunjungan</label><br />

                    <input
                        class="input-form"
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        required />

                </div>

                <div class="form-group">

                    <p>Jenis Pesan</p>

                    <input
                        type="radio"
                        id="pertanyaan"
                        name="jenis_pesan"
                        value="pertanyaan"
                        required />

                    <label for="pertanyaan">Pertanyaan</label>

                    <input
                        type="radio"
                        id="saran"
                        name="jenis_pesan"
                        value="saran" />

                    <label for="saran">Saran</label>

                </div>

                <div class="form-group">

                    <p>Topik yang Diminati</p>

                    <input
                        type="checkbox"
                        id="minat-html"
                        name="minat[]"
                        value="HTML" />

                    <label for="minat-html">HTML</label>

                    <input
                        type="checkbox"
                        id="minat-css"
                        name="minat[]"
                        value="CSS" />

                    <label for="minat-css">CSS</label>

                </div>

                <div class="form-group">

                    <label for="prodi">Program Studi</label><br />

                    <select
                        class="input-form"
                        id="prodi"
                        name="prodi"
                        required>

                        <option value="">-- Pilih Program Studi --</option>

                        <option value="SI">Sistem Informasi</option>

                        <option value="TI">Teknik Informatika</option>

                    </select>

                </div>

                <div class="form-group">

                    <label for="pesan">Pesan</label><br />

                    <textarea
                        class="input-form"
                        id="pesan"
                        name="pesan"
                        maxlength="300"
                        placeholder="Tulis pesan Anda"
                        required></textarea>

                </div>

                <button type="submit">Kirim</button>

                <button type="reset">Batal</button>

                <p
                    class="form-feedback"
                    data-form-feedback
                    aria-live="polite"></p>

            </form>

            <!-- P11: MENAMPILKAN DATA KONTAK DARI DATABASE -->

            <article
                id="hasilKontak"
                class="submission-result"
                aria-live="polite">

                <h3>Data Kontak dari Basis Data</h3>

                <?php if (count($dataKontak) > 0): ?>

                    <!-- Perulangan foreach menampilkan data kontak. -->

                    <?php foreach ($dataKontak as $data): ?>

                        <section>

                            <p>
                                <strong>ID:</strong>
                                <?= bersihkan($data["id"]); ?>
                            </p>

                            <p>
                                <strong>Nama:</strong>
                                <?= bersihkan($data["nama"]); ?>
                            </p>

                            <p>
                                <strong>Email:</strong>
                                <?= bersihkan($data["email"]); ?>
                            </p>

                            <p>
                                <strong>Semester:</strong>
                                <?= bersihkan($data["semester"]); ?>
                            </p>

                            <p>
                                <strong>Tanggal Kunjungan:</strong>
                                <?= bersihkan($data["tanggal"]); ?>
                            </p>

                            <p>
                                <strong>Jenis Pesan:</strong>
                                <?= bersihkan($data["jenis_pesan"]); ?>
                            </p>

                            <p>
                                <strong>Topik yang Diminati:</strong>
                                <?= bersihkan($data["minat"]); ?>
                            </p>

                            <p>
                                <strong>Program Studi:</strong>
                                <?= bersihkan($data["prodi"]); ?>
                            </p>

                            <p>
                                <strong>Pesan:</strong>
                                <?= nl2br(bersihkan($data["pesan"])); ?>
                            </p>

                        </section>

                        <hr />

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>Belum ada data kontak yang tersimpan.</p>

                <?php endif; ?>

            </article>

        </section>

    </main>

    <!-- FOOTER -->

    <footer>

        <p>
            &copy; <?= date("Y"); ?>

            <?= bersihkan($namaMahasiswa); ?>

            [<?= bersihkan($nim); ?>]
        </p>

    </footer>

    <script src="script.js"></script>

</body>

</html>
