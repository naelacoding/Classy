
<?php
// Memulai session
session_start();

// Menghubungkan langsung ke config.php
require_once __DIR__ . '/../config.php';

// Membuat objek database
$db = new Database();

// Memeriksa apakah admin sudah login
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

// Fungsi untuk mengamankan output HTML
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

// Fungsi untuk mengarahkan halaman
if (!function_exists('go')) {
    function go($url)
    {
        header("Location: " . $url);
        exit;
    }
}

// Mengambil ID jadwal dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data jadwal jika sedang edit
$edit = $id
    ? $db->get('jadwal', ['id_jadwal' => $id])
    : null;

// Jika ID tersedia tetapi data tidak ditemukan
if ($id && !$edit) {
    go('jadwal.php');
}

// Mengambil daftar mata kuliah
$matkul = $db->show('matkul');

if (!is_array($matkul)) {
    $matkul = [];
}

// Menyiapkan variabel error
$error = '';

// Mengambil data lama saat edit
$judulLama = $edit['judul'] ?? '';
$keteranganLama = $edit['keterangan'] ?? '';

// Memproses form ketika tombol simpan ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil data dari form
    $id_matkul = (int) ($_POST['id_matkul'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $jam_mulai = $_POST['jam_mulai'] ?? '';
    $jam_selesai = $_POST['jam_selesai'] ?? '';
    $ruangan = trim($_POST['ruangan'] ?? '');

    // Mengambil ID admin dari session
    $id_user = (int) ($_SESSION['id_user'] ?? 0);

    // Memeriksa kelengkapan data
    if (!$id_user) {

        $error = 'ID admin tidak ditemukan. Silakan logout dan login kembali.';

    } elseif (
        !$id_matkul ||
        !$judul ||
        !$tanggal ||
        !$jam_mulai ||
        !$jam_selesai ||
        !$ruangan
    ) {

        $error = 'Mata kuliah, judul, tanggal, jam, dan ruangan wajib diisi.';

    } else {

        // Menyusun data yang akan disimpan
        $data = [
            'id_user' => $id_user,
            'id_matkul' => $id_matkul,
            'judul' => $judul,
            'keterangan' => $keterangan,
            'tanggal' => $tanggal,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai,
            'ruangan' => $ruangan
        ];

        // Jika ID tersedia, berarti sedang mengedit jadwal
        if ($id) {

            $ok = $db->save(
                'jadwal',
                $data,
                ['id_jadwal' => $id]
            );

            $pesan = 'Jadwal berhasil diperbarui.';

        } else {

            // Jika tidak ada ID, berarti menambahkan jadwal baru
            $ok = $db->insert('jadwal', $data);

            $pesan = 'Jadwal berhasil ditambahkan.';
        }

        // Memeriksa hasil penyimpanan
        if ($ok) {

            $_SESSION['flash'] = $pesan;
            go('jadwal.php');

        } else {

            $error = 'Jadwal gagal disimpan. Periksa struktur tabel dan config.php.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $id ? 'Edit Jadwal' : 'Tambah Jadwal' ?> | CLASSY</title>

    <!-- CSS AdminLTE -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- Navbar -->
    <nav class="app-header navbar navbar-expand bg-body">

        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#">
                        <i class="bi bi-list"></i>
                    </a>
                </li>

                <li class="nav-item">
                    <span class="nav-link fw-bold">CLASSY</span>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="../logout.php" class="nav-link">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </a>
                </li>
            </ul>

        </div>

    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <span class="brand-text fw-light">CLASSY ADMIN</span>
            </a>
        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="jadwal.php" class="nav-link active">
                            <i class="nav-icon bi bi-calendar-week"></i>
                            <p>Jadwal</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="matkul.php" class="nav-link">
                            <i class="nav-icon bi bi-book"></i>
                            <p>Mata Kuliah</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="tugas.php" class="nav-link">
                            <i class="nav-icon bi bi-journal-text"></i>
                            <p>Tugas</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="komentar.php" class="nav-link">
                            <i class="nav-icon bi bi-chat-dots"></i>
                            <p>Komentar</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="notifikasi.php" class="nav-link">
                            <i class="nav-icon bi bi-bell"></i>
                            <p>Notifikasi</p>
                        </a>
                    </li>

                </ul>
            </nav>

        </div>

    </aside>

    <!-- Konten utama -->
    <main class="app-main">

        <!-- Judul halaman -->
        <div class="app-content-header">
            <div class="container-fluid">
                <h3><?= $id ? 'Edit Jadwal Kuliah' : 'Tambah Jadwal Kuliah' ?></h3>
                <p class="text-muted">
                    <?= $id ? 'Perbarui informasi jadwal kuliah.' : 'Tambahkan pengingat jadwal kuliah baru.' ?>
                </p>
            </div>
        </div>

        <!-- Form jadwal -->
        <div class="app-content">

            <div class="container-fluid">

                <div class="card card-primary">

                    <div class="card-header">
                        <h3 class="card-title">
                            <?= $id ? 'Edit Jadwal Kuliah' : 'Tambah Jadwal Kuliah' ?>
                        </h3>
                    </div>

                    <form method="post">

                        <div class="card-body">

                            <!-- Menampilkan pesan error -->
                            <?php if ($error): ?>
                                <div class="alert alert-danger">
                                    <?= h($error) ?>
                                </div>
                            <?php endif; ?>

                            <!-- Pilihan mata kuliah -->
                            <div class="mb-3">

                                <label class="form-label required">
                                    Mata Kuliah
                                </label>

                                <select name="id_matkul" class="form-select" required>

                                    <option value="">
                                        -- Pilih Mata Kuliah --
                                    </option>

                                    <?php foreach ($matkul as $m): ?>

                                        <option
                                            value="<?= (int) $m['id_matkul'] ?>"
                                            <?= (int) ($_POST['id_matkul'] ?? $edit['id_matkul'] ?? 0) === (int) $m['id_matkul'] ? 'selected' : '' ?>
                                        >
                                            <?= h($m['nama_matkul']) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <!-- Input judul pengingat -->
                            <div class="mb-3">

                                <label class="form-label required">
                                    Judul Pengingat
                                </label>

                                <input
                                    type="text"
                                    name="judul"
                                    class="form-control"
                                    required
                                    value="<?= h($_POST['judul'] ?? $judulLama) ?>"
                                    placeholder="Contoh: Kuliah Pemrograman Web"
                                >

                            </div>

                            <!-- Input keterangan -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Keterangan
                                </label>

                                <textarea
                                    name="keterangan"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Masukkan keterangan jadwal kuliah..."
                                ><?= h($_POST['keterangan'] ?? $keteranganLama) ?></textarea>

                            </div>

                            <!-- Input tanggal dan jam -->
                            <div class="row">

                                <div class="col-md-4 mb-3">

                                    <label class="form-label required">
                                        Tanggal
                                    </label>

                                    <input
                                        type="date"
                                        name="tanggal"
                                        class="form-control"
                                        required
                                        value="<?= h($_POST['tanggal'] ?? $edit['tanggal'] ?? '') ?>"
                                    >

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label required">
                                        Jam Mulai
                                    </label>

                                    <input
                                        type="time"
                                        name="jam_mulai"
                                        class="form-control"
                                        required
                                        value="<?= h($_POST['jam_mulai'] ?? $edit['jam_mulai'] ?? '') ?>"
                                    >

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label required">
                                        Jam Selesai
                                    </label>

                                    <input
                                        type="time"
                                        name="jam_selesai"
                                        class="form-control"
                                        required
                                        value="<?= h($_POST['jam_selesai'] ?? $edit['jam_selesai'] ?? '') ?>"
                                    >

                                </div>

                            </div>

                            <!-- Input ruangan -->
                            <div class="mb-3">

                                <label class="form-label required">
                                    Ruangan
                                </label>

                                <input
                                    type="text"
                                    name="ruangan"
                                    class="form-control"
                                    required
                                    value="<?= h($_POST['ruangan'] ?? $edit['ruangan'] ?? '') ?>"
                                    placeholder="Contoh: Lab Komputer 2"
                                >

                            </div>

                        </div>

                        <!-- Tombol simpan dan kembali -->
                        <div class="card-footer">

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i>
                                Simpan
                            </button>

                            <a href="jadwal.php" class="btn btn-secondary">
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="app-footer">
        <strong>CLASSY</strong> - Sistem Pengingat Jadwal dan Tugas Kuliah.
    </footer>

</div>

<!-- JavaScript AdminLTE -->
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
