
<?php
require_once("fungsi.php");
require_once("koneksi.php");

// Memastikan session aktif.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa koneksi database.
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if (!mysqli_select_db($koneksi, "db_pwd_2611500024")) {
    die("Database tidak ditemukan: " . mysqli_error($koneksi));
}

mysqli_set_charset($koneksi, "utf8mb4");

// Nilai awal formulir.
$formData = [
    "nama" => "",
    "email" => "",
    "semester" => "",
    "tanggal" => "",
    "jenis_pesan" => "",
    "minat" => [],
    "prodi" => "",
    "pesan" => ""
];

// P12: Memproses data formulir menggunakan POST.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim((string)($_POST["nama"] ?? ""));
    $email = trim((string)($_POST["email"] ?? ""));
    $semesterForm = trim((string)($_POST["semester"] ?? ""));
    $tanggal = trim((string)($_POST["tanggal"] ?? ""));
    $jenisPesan = trim((string)($_POST["jenis_pesan"] ?? ""));
    $minat = $_POST["minat"] ?? [];
    $prodi = trim((string)($_POST["prodi"] ?? ""));
    $pesan = trim((string)($_POST["pesan"] ?? ""));

    if (!is_array($minat)) {
        $minat = [];
    }

    // Menyimpan nilai formulir sementara.
    $formData = [
        "nama" => $nama,
        "email" => $email,
        "semester" => $semesterForm,
        "tanggal" => $tanggal,
        "jenis_pesan" => $jenisPesan,
        "minat" => $minat,
        "prodi" => $prodi,
        "pesan" => $pesan
    ];

    // Validasi data.
    $errors = [];

    if (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors[] = "Nama harus 3 sampai 50 karakter.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 255) {
        $errors[] = "Format email tidak valid.";
    }

    if (!ctype_digit($semesterForm) ||
        (int)$semesterForm < 1 ||
        (int)$semesterForm > 14) {
        $errors[] = "Semester harus antara 1 sampai 14.";
    }

    $tanggalObj = DateTime::createFromFormat("!Y-m-d", $tanggal);

    if (!$tanggalObj || $tanggalObj->format("Y-m-d") !== $tanggal) {
        $errors[] = "Tanggal tidak valid.";
    }

    if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
        $errors[] = "Silakan pilih jenis pesan.";
    }

    $pilihanMinat = ["HTML", "CSS"];

    foreach ($minat as $item) {
        if (!is_string($item) ||
            !in_array($item, $pilihanMinat, true)) {
            $errors[] = "Pilihan minat tidak valid.";
            break;
        }
    }

    if (!in_array($prodi, ["SI", "TI"], true)) {
        $errors[] = "Program studi tidak valid.";
    }

    if ($pesan === "" || strlen($pesan) > 300) {
        $errors[] = "Pesan wajib diisi maksimal 300 karakter.";
    }

    // Jika tidak ada kesalahan, simpan ke database.
    if (empty($errors)) {

        $minatDB = implode(", ", $minat);
        $semesterDB = (int)$semesterForm;

        // P12: Query INSERT.
        $sql = "INSERT INTO tbl_kontak_2611500024
                (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        // Menyiapkan prepared statement.
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssisssss",
                $nama,
                $email,
                $semesterDB,
                $tanggal,
                $jenisPesan,
                $minatDB,
                $prodi,
                $pesan
            );

            if (mysqli_stmt_execute($stmt)) {

                unset($_SESSION["form_data"]);

                $_SESSION["flash_message"] = [
                    "type" => "success",
                    "message" => "Data kontak berhasil disimpan ke database."
                ];

            } else {

                $_SESSION["form_data"] = $formData;

                $_SESSION["flash_message"] = [
                    "type" => "error",
                    "message" => "Data gagal disimpan: " .
                        mysqli_stmt_error($stmt)
                ];
            }

            mysqli_stmt_close($stmt);

        } else {

            $_SESSION["form_data"] = $formData;

            $_SESSION["flash_message"] = [
                "type" => "error",
                "message" => "Persiapan kueri gagal: " .
                    mysqli_error($koneksi)
            ];
        }

    } else {

        // Mempertahankan data jika validasi gagal.
        $_SESSION["form_data"] = $formData;

        $_SESSION["flash_message"] = [
            "type" => "error",
            "message" => implode(" ", $errors)
        ];
    }

    // PRG: Post-Redirect-Get.
    header("Location: index.php#contact");
    exit;
}

// Mengembalikan data formulir setelah redirect.
if (isset($_SESSION["form_data"])) {
    $formData = $_SESSION["form_data"];
    unset($_SESSION["form_data"]);
}

// Mengambil flash message.
$flashMessage = $_SESSION["flash_message"] ?? null;
unset($_SESSION["flash_message"]);

// P11: READ data kontak dari database.
$sql = "SELECT * FROM tbl_kontak_2611500024 ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Kueri SELECT gagal: " . mysqli_error($koneksi));
}

$dataKontak = [];

while ($baris = mysqli_fetch_assoc($hasil)) {
    $dataKontak[] = $baris;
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

// Bagian 3: Percabangan.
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

// Bagian 4: Switch-case.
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

                <p>Nama: <?= bersihkan($namaMahasiswa); ?></p>

                <p>NIM: <?= bersihkan($nim); ?></p>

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

            <!-- P12: FLASH MESSAGE -->

            <?php if ($flashMessage): ?>

                <p
                    class="form-feedback"
                    role="status"
                    aria-live="polite">
                    <?= bersihkan($flashMessage["message"]); ?>
                </p>

            <?php endif; ?>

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
                        value="<?= bersihkan($formData["nama"]); ?>"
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
                        value="<?= bersihkan($formData["email"]); ?>"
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
                        value="<?= bersihkan($formData["semester"]); ?>"
                        required />

                </div>

                <div class="form-group">

                    <label for="tanggal">Tanggal Kunjungan</label><br />

                    <input
                        class="input-form"
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="<?= bersihkan($formData["tanggal"]); ?>"
                        required />

                </div>

                <div class="form-group">

                    <p>Jenis Pesan</p>

                    <input
                        type="radio"
                        id="pertanyaan"
                        name="jenis_pesan"
                        value="pertanyaan"
                        <?= $formData["jenis_pesan"] === "pertanyaan" ? "checked" : ""; ?>
                        required />

                    <label for="pertanyaan">Pertanyaan</label>

                    <input
                        type="radio"
                        id="saran"
                        name="jenis_pesan"
                        value="saran"
                        <?= $formData["jenis_pesan"] === "saran" ? "checked" : ""; ?> />

                    <label for="saran">Saran</label>

                </div>

                <div class="form-group">

                    <p>Topik yang Diminati</p>

                    <input
                        type="checkbox"
                        id="minat-html"
                        name="minat[]"
                        value="HTML"
                        <?= in_array("HTML", $formData["minat"], true) ? "checked" : ""; ?> />

                    <label for="minat-html">HTML</label>

                    <input
                        type="checkbox"
                        id="minat-css"
                        name="minat[]"
                        value="CSS"
                        <?= in_array("CSS", $formData["minat"], true) ? "checked" : ""; ?> />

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

                        <option
                            value="SI"
                            <?= $formData["prodi"] === "SI" ? "selected" : ""; ?>>
                            Sistem Informasi
                        </option>

                        <option
                            value="TI"
                            <?= $formData["prodi"] === "TI" ? "selected" : ""; ?>>
                            Teknik Informatika
                        </option>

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
                        required><?= bersihkan($formData["pesan"]); ?></textarea>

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
