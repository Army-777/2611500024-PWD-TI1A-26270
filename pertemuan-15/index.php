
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

// P14/P15: Memproses formulir tambah, edit, dan hapus menggunakan POST.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "tambah";
    $idUpdate = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);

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

    $errors = [];

    // Memastikan aksi formulir valid.
    if (!in_array($aksi, ["tambah", "update", "hapus"], true)) {
        $errors[] = "Aksi formulir tidak valid.";
    }

    // P15: DELETE diproses terpisah agar tidak melewati validasi formulir kontak.
    if ($aksi === "hapus") {
        $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
        $idHapus = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        $tipePesan = "error";

        if ($idHapus === false) {
            $pesanHapus = "ID data tidak valid. Penghapusan tidak dapat dilakukan.";
        } else {
            // P15: DELETE menggunakan MySQLi Prepared Statement.
            $sqlDelete = "DELETE FROM tbl_kontak_2611500024 WHERE id = ?";
            $stmtDelete = mysqli_prepare($koneksi, $sqlDelete);

            if (!$stmtDelete) {
                $pesanHapus = "Kueri DELETE gagal disiapkan.";
            } else {
                mysqli_stmt_bind_param($stmtDelete, "i", $idHapus);

                if (!mysqli_stmt_execute($stmtDelete)) {
                    $pesanHapus = "Penghapusan data gagal dijalankan.";
                } elseif (mysqli_stmt_affected_rows($stmtDelete) === 1) {
                    $tipePesan = "success";
                    $pesanHapus = "Data berhasil dihapus.";
                } else {
                    $pesanHapus = "Data tidak ditemukan atau tidak ada data yang dihapus.";
                }

                mysqli_stmt_close($stmtDelete);
            }
        }

        // P15: PRG dan flash message.
        unset($_SESSION["form_data"], $_SESSION["form_action"], $_SESSION["form_id"]);
        $_SESSION["flash_message"] = [
            "type" => $tipePesan,
            "message" => $pesanHapus
        ];
        header("Location: index.php#contact");
        exit;
    }

    // Validasi primary key untuk UPDATE dan memastikan record tersedia.
    if ($aksi === "update") {
        if ($idUpdate === false || $idUpdate === null || $idUpdate <= 0) {
            $errors[] = "ID kontak untuk diperbarui tidak valid.";
        } else {
            $cekSql = "SELECT id FROM tbl_kontak_2611500024 WHERE id = ?";
            $cekStmt = mysqli_prepare($koneksi, $cekSql);

            if (!$cekStmt) {
                $errors[] = "Pemeriksaan data gagal: " . mysqli_error($koneksi);
            } else {
                mysqli_stmt_bind_param($cekStmt, "i", $idUpdate);
                mysqli_stmt_execute($cekStmt);
                $cekHasil = mysqli_stmt_get_result($cekStmt);
                $recordAda = mysqli_fetch_assoc($cekHasil);
                mysqli_stmt_close($cekStmt);

                if (!$recordAda) {
                    $errors[] = "Data kontak dengan ID tersebut tidak ditemukan.";
                }
            }
        }
    }

    // Validasi dan normalisasi data masukan.
    if (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors[] = "Nama harus 3 sampai 50 karakter.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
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
        if (!is_string($item) || !in_array($item, $pilihanMinat, true)) {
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

    if (empty($errors)) {
        $minatDB = implode(", ", $minat);
        $semesterDB = (int)$semesterForm;

        if ($aksi === "update") {
            // P14: UPDATE menggunakan MySQLi Prepared Statement.
            $sqlSimpan = "UPDATE tbl_kontak_2611500024
                          SET nama = ?, email = ?, semester = ?, tanggal = ?,
                              jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
                          WHERE id = ?";
            $stmtSimpan = mysqli_prepare($koneksi, $sqlSimpan);

            if ($stmtSimpan) {
                mysqli_stmt_bind_param(
                    $stmtSimpan,
                    "ssisssssi",
                    $nama,
                    $email,
                    $semesterDB,
                    $tanggal,
                    $jenisPesan,
                    $minatDB,
                    $prodi,
                    $pesan,
                    $idUpdate
                );

                if (mysqli_stmt_execute($stmtSimpan)) {
                    unset($_SESSION["form_data"], $_SESSION["form_action"], $_SESSION["form_id"]);
                    $_SESSION["flash_message"] = [
                        "type" => "success",
                        "message" => "Perubahan data kontak berhasil disimpan."
                    ];
                    mysqli_stmt_close($stmtSimpan);
                    header("Location: index.php#contact");
                    exit;
                } else {
                    $errors[] = "UPDATE gagal: " . mysqli_stmt_error($stmtSimpan);
                }
                mysqli_stmt_close($stmtSimpan);
            } else {
                $errors[] = "Persiapan UPDATE gagal: " . mysqli_error($koneksi);
            }
        } else {
            // CREATE dari P13 tetap dipertahankan.
            $sqlSimpan = "INSERT INTO tbl_kontak_2611500024
                          (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmtSimpan = mysqli_prepare($koneksi, $sqlSimpan);

            if ($stmtSimpan) {
                mysqli_stmt_bind_param(
                    $stmtSimpan,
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

                if (mysqli_stmt_execute($stmtSimpan)) {
                    unset($_SESSION["form_data"], $_SESSION["form_action"], $_SESSION["form_id"]);
                    $_SESSION["flash_message"] = [
                        "type" => "success",
                        "message" => "Data kontak berhasil disimpan ke database."
                    ];
                    mysqli_stmt_close($stmtSimpan);
                    header("Location: index.php#contact");
                    exit;
                } else {
                    $errors[] = "Data gagal disimpan: " . mysqli_stmt_error($stmtSimpan);
                }
                mysqli_stmt_close($stmtSimpan);
            } else {
                $errors[] = "Persiapan INSERT gagal: " . mysqli_error($koneksi);
            }
        }
    }

    // Jika gagal, simpan nilai formulir dan arahkan kembali sesuai aksi.
    $_SESSION["form_data"] = $formData;
    $_SESSION["form_action"] = $aksi;
    $_SESSION["form_id"] = ($aksi === "update") ? $idUpdate : null;
    $_SESSION["flash_message"] = [
        "type" => "error",
        "message" => implode(" ", $errors)
    ];

    if ($aksi === "update" && $idUpdate > 0) {
        header("Location: index.php?id=" . $idUpdate . "#contact");
    } else {
        header("Location: index.php#contact");
    }
    exit;
}

// Mengembalikan nilai formulir setelah redirect jika proses sebelumnya gagal.
if (isset($_SESSION["form_data"])) {
    $formData = $_SESSION["form_data"];
}

$formAction = $_SESSION["form_action"] ?? "tambah";
$formId = $_SESSION["form_id"] ?? null;

// Mengambil flash message satu kali.
$flashMessage = $_SESSION["flash_message"] ?? null;
unset($_SESSION["flash_message"]);

// P13: Mengambil satu data kontak berdasarkan ID untuk ditampilkan pada formulir edit.
$modeEdit = isset($_GET["id"]);
$dataEdit = null;
$idEdit = null;

if ($modeEdit) {
    $idEdit = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

    if ($idEdit === false || $idEdit === null || $idEdit <= 0) {
        $flashMessage = [
            "type" => "error",
            "message" => "ID kontak tidak valid."
        ];
        $modeEdit = false;
    } else {
        $sqlEdit = "SELECT * FROM tbl_kontak_2611500024 WHERE id = ?";
        $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

        if ($stmtEdit) {
            mysqli_stmt_bind_param($stmtEdit, "i", $idEdit);

            if (mysqli_stmt_execute($stmtEdit)) {
                $hasilEdit = mysqli_stmt_get_result($stmtEdit);
                $dataEdit = mysqli_fetch_assoc($hasilEdit);

                if (!$dataEdit) {
                    $flashMessage = [
                        "type" => "error",
                        "message" => "Data kontak tidak ditemukan."
                    ];
                    $modeEdit = false;
                }
            } else {
                $flashMessage = [
                    "type" => "error",
                    "message" => "Gagal mengambil data kontak."
                ];
                $modeEdit = false;
            }
            mysqli_stmt_close($stmtEdit);
        } else {
            $flashMessage = [
                "type" => "error",
                "message" => "Persiapan kueri Edit gagal."
            ];
            $modeEdit = false;
        }
    }
}

// Jika validasi UPDATE gagal, gunakan kembali nilai yang dikirim pengguna.
if ($modeEdit && $dataEdit !== null &&
    $formAction === "update" && (int)$formId === (int)$idEdit) {
    $nilaiForm = $formData;
} else {
    $nilaiForm = ($modeEdit && $dataEdit !== null) ? $dataEdit : $formData;
}

// Mengubah nilai minat dari database menjadi array untuk checkbox.
$minatForm = $nilaiForm["minat"] ?? [];
if (is_string($minatForm)) {
    $minatForm = $minatForm === ""
        ? []
        : array_map("trim", explode(",", $minatForm));
}
if (!is_array($minatForm)) {
    $minatForm = [];
}

// P11: READ semua data kontak.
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
const PROFIL_GITHUB = "Army-777";

$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;

$semesterValid = $semester >= 1 && $semester <= $batasSemester;

$statusSemester = ($semesterValid && $statusAktif)
    ? "Sesuai rentang"
    : "Perlu diperiksa";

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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa - Army Steven Lubis</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<header>
    <div class="header-top">
        <h1>Profil Mahasiswa</h1>
        <button class="nav-toggle" id="navToggle" type="button"
            aria-label="Buka navigasi" aria-controls="navMenu"
            aria-expanded="false">&#9776;</button>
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
    <section id="home">
        <h2>Selamat Datang</h2>
        <p>
            Halo, saya <?= tebal($namaMahasiswa); ?>.
            Saya sedang mempelajari mata kuliah
            <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong>
            pada tahun akademik <?= bersihkan($tahunAkademik); ?>.
        </p>
        <img src="img/foto-profil.jpg"
            alt="Foto profil Army Steven Lubis">
    </section>

    <section id="about">
        <h2>Tentang Saya</h2>
        <article>
            <h3>Profil Singkat</h3>
            <p>Nama: <?= bersihkan($namaMahasiswa); ?></p>
            <p>NIM: <?= bersihkan($nim); ?></p>
            <p>Program Studi: <?= bersihkan($namaProdi . " (" . $programStudi . ")"); ?></p>
            <p>Fokus program studi: <?= bersihkan($fokusProgramStudi); ?></p>
            <p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
            <p>Semester: <?= bersihkan($semester . " (" . $keteranganSemester . ")"); ?></p>
            <p>Sisa semester hingga batas: <?= bersihkan($sisaSemester); ?></p>
            <p>Pemeriksaan rentang semester: <?= bersihkan($statusSemester); ?></p>
            <p>IPK: <?= number_format($ipk, 2, ',', '.'); ?></p>
            <p>Catatan tambahan:
                <?= $catatanTambahan === null ? "Belum ada" : bersihkan($catatanTambahan); ?>
            </p>

            <h3>Target Belajar (Perulangan for)</h3>
            <ol>
                <?php
                for ($i = 1; $i <= 5; $i++) {
                    echo "<li>Target belajar ke-" . $i . ": ";
                    switch ($i) {
                        case 1: echo "Memahami sintaks dasar PHP."; break;
                        case 2: echo "Menggunakan variabel dan konstanta."; break;
                        case 3: echo "Menerapkan operator dan percabangan."; break;
                        case 4: echo "Menggunakan perulangan for dan while."; break;
                        default: echo "Belum dipetakan."; break;
                    }
                    echo "</li>";
                }
                ?>
            </ol>

            <h3>Teknologi Web yang Dipelajari</h3>
            <p>Teknologi pertama yang dipelajari: <?= bersihkan($teknologiWeb[0]); ?></p>
            <ul>
                <?php foreach ($teknologiWeb as $teknologi): ?>
                    <li><?= bersihkan($teknologi); ?></li>
                <?php endforeach; ?>
            </ul>

            <h3>Semester (Perulangan while)</h3>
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

    <section id="contact">
        <h2>Kontak</h2>

        <p>
            Kunjungi
            <a target="_blank" rel="noopener noreferrer"
                href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">
                profil GitHub saya
            </a>.
        </p>

        <?php if ($flashMessage): ?>
            <p class="form-feedback form-feedback-<?= bersihkan($flashMessage["type"]); ?>"
                role="status" aria-live="polite">
                <?= bersihkan($flashMessage["message"]); ?>
            </p>
        <?php endif; ?>

        <?php if ($modeEdit && $dataEdit !== null): ?>
            <h3>Formulir Edit Data Kontak</h3>

            <p>Menampilkan data kontak dengan ID:
                <strong><?= bersihkan($dataEdit["id"]); ?></strong>
            </p>

            <p class="edit-information">
                Ubah data kontak pada formulir berikut, lalu tekan tombol Simpan Perubahan.
            </p>
        <?php else: ?>
            <h3>Formulir Kontak</h3>
        <?php endif; ?>

        <form id="contactForm" class="js-contact-form"
            data-validation="contact" action="index.php"
            method="post" novalidate>

            <?php if ($modeEdit && $dataEdit !== null): ?>
                <input type="hidden" name="aksi" value="update">
                <input type="hidden" name="id" value="<?= bersihkan($idEdit); ?>">
            <?php else: ?>
                <input type="hidden" name="aksi" value="tambah">
            <?php endif; ?>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label><br>
                <input class="input-form" type="text" id="nama"
                    name="nama" placeholder="Masukkan nama lengkap"
                    minlength="3" maxlength="50"
                    value="<?= bersihkan($nilaiForm["nama"]); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label><br>
                <input class="input-form" type="email" id="email"
                    name="email" placeholder="nama@email.com"
                    value="<?= bersihkan($nilaiForm["email"]); ?>" required>
            </div>

            <div class="form-group">
                <label for="semester">Semester</label><br>
                <input class="input-form" type="number" id="semester"
                    name="semester" min="1" max="14"
                    value="<?= bersihkan($nilaiForm["semester"]); ?>" required>
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal Kunjungan</label><br>
                <input class="input-form" type="date" id="tanggal"
                    name="tanggal"
                    value="<?= bersihkan($nilaiForm["tanggal"]); ?>" required>
            </div>

            <div class="form-group">
                <p>Jenis Pesan</p>
                <input type="radio" id="pertanyaan" name="jenis_pesan"
                    value="pertanyaan"
                    <?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : ""; ?>
                    required>
                <label for="pertanyaan">Pertanyaan</label>

                <input type="radio" id="saran" name="jenis_pesan"
                    value="saran"
                    <?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : ""; ?>>
                <label for="saran">Saran</label>
            </div>

            <div class="form-group">
                <p>Topik yang Diminati</p>
                <input type="checkbox" id="minat-html" name="minat[]"
                    value="HTML"
                    <?= in_array("HTML", $minatForm, true) ? "checked" : ""; ?>>
                <label for="minat-html">HTML</label>

                <input type="checkbox" id="minat-css" name="minat[]"
                    value="CSS"
                    <?= in_array("CSS", $minatForm, true) ? "checked" : ""; ?>>
                <label for="minat-css">CSS</label>
            </div>

            <div class="form-group">
                <label for="prodi">Program Studi</label><br>
                <select class="input-form" id="prodi" name="prodi" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <option value="SI"
                        <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : ""; ?>>
                        Sistem Informasi
                    </option>
                    <option value="TI"
                        <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : ""; ?>>
                        Teknik Informatika
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="pesan">Pesan</label><br>
                <textarea class="input-form" id="pesan" name="pesan"
                    maxlength="300" placeholder="Tulis pesan Anda"
                    required><?= bersihkan($nilaiForm["pesan"]); ?></textarea>
            </div>

            <?php if ($modeEdit && $dataEdit !== null): ?>
                <button type="submit">Simpan Perubahan</button>
                <a href="index.php#contact">Batal</a>
            <?php else: ?>
                <button type="submit">Kirim</button>
                <button type="reset">Batal</button>
            <?php endif; ?>

            <p class="form-feedback" data-form-feedback aria-live="polite"></p>
        </form>

        <!-- P11: Menampilkan data kontak dari database. -->
        <article id="hasilKontak" class="submission-result" aria-live="polite">
            <h3>Data Kontak dari Basis Data</h3>

            <?php if (count($dataKontak) > 0): ?>
                <?php foreach ($dataKontak as $data): ?>
                    <section>
                        <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
                        <p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
                        <p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
                        <p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p>
                        <p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($data["tanggal"]); ?></p>
                        <p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p>
                        <p><strong>Topik yang Diminati:</strong> <?= bersihkan($data["minat"]); ?></p>
                        <p><strong>Program Studi:</strong> <?= bersihkan($data["prodi"]); ?></p>
                        <p><strong>Pesan:</strong> <?= nl2br(bersihkan($data["pesan"])); ?></p>

                        <!-- P13/P15: Tombol Edit dan Delete berdasarkan ID. -->
                        <div class="aksi-data">
                            <a class="btn-edit" href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a>

                            <form action="index.php" method="post"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= bersihkan($data["id"]); ?>">
                                <button class="btn-delete" type="submit">Delete</button>
                            </form>
                        </div>
                    </section>
                    <hr>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Belum ada data kontak yang tersimpan.</p>
            <?php endif; ?>
        </article>
    </section>
</main>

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
