
<?php
// Memulai session
session_start();

// Menghubungkan langsung ke config.php
require_once __DIR__ . '/../config.php';

// Membuat objek database
$db = new Database();

// Memeriksa apakah pengguna sudah login sebagai admin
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

// Mengambil komentar mahasiswa beserta informasi jadwal

$data = $db->sql("
    SELECT
        k.*,

        (SELECT u.user
         FROM users u
         WHERE u.id_user = k.id_user
        ) AS user,

        (SELECT j.judul
         FROM jadwal j
         WHERE j.id_jadwal = k.id_jadwal
        ) AS judul_jadwal,

        (SELECT j.tanggal
         FROM jadwal j
         WHERE j.id_jadwal = k.id_jadwal
        ) AS tanggal

    FROM komentar k
    ORDER BY k.created_at DESC
");

if (!is_array($data)) {
    $data = [];
}


// Memastikan hasil query berbentuk array
if (!is_array($data)) {
    $data = [];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notifikasi Admin | CLASSY</title>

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
                    <span class="nav-link fw-semibold">CLASSY - Sistem Pengingat Kuliah</span>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                
                <li class="nav-item">
                    <a href="../logout.php" class="nav-link text-danger">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </a>
                </li>
            </ul>

        </div>

    </nav>

    <!-- ======================================
         6. SIDEBAR
    ======================================= -->

    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="dashboard.php" class="brand-link">
                <span class="brand-text fw-bold fs-4">CLASSY</span>
            </a>
        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul
                    class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu"
                >

                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="jadwal.php" class="nav-link">
                            <i class="nav-icon bi bi-calendar-week"></i>
                            <p>Pengingat Jadwal</p>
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
                            <p>Data Tugas</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="komentar.php" class="nav-link">
                            <i class="nav-icon bi bi-chat-dots"></i>
                            <p>Komentar Mahasiswa</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="notifikasi.php" class="nav-link active">
                            <i class="nav-icon bi bi-bell"></i>
                            <p>Notifikasi</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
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
                <h3>Notifikasi</h3>
                <p class="text-muted">
                    Aktivitas dan komentar dari mahasiswa.
                </p>
            </div>
        </div>

        <!-- Isi halaman -->
        <div class="app-content">

            <div class="container-fluid">

                <div class="card">

                    <!-- Header card -->
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-bell"></i>
                            Aktivitas Mahasiswa
                        </h3>
                    </div>

                    <!-- Body card -->
                    <div class="card-body">

                        <?php if (empty($data)): ?>

                            <!-- Pesan jika belum ada komentar -->
                            <div class="alert alert-info">
                                Belum ada komentar dari mahasiswa.
                            </div>

                        <?php else: ?>

                            <!-- Menampilkan setiap komentar mahasiswa -->
                            <?php foreach ($data as $n): ?>

                                <div class="alert alert-light border">

                                    <div class="d-flex gap-3">

                                        <i class="bi bi-chat-dots fs-3 text-primary"></i>

                                        <div>

                                            <h5 class="mb-1">
                                                Komentar Baru dari Mahasiswa
                                            </h5>

                                            <!-- Nama mahasiswa -->
                                            <strong>
                                                <?= h($n['user'] ?? 'Mahasiswa') ?>
                                            </strong>

                                            <!-- Isi komentar -->
                                            <p class="mb-1">
                                                <?= nl2br(h($n['isi_komentar'] ?? '')) ?>
                                            </p>

                                            <!-- Informasi jadwal dan waktu komentar -->
                                            <small class="text-muted">
                                                Jadwal:
                                                <?= h($n['judul_jadwal'] ?? '-') ?>

                                                <br>

                                                Tanggal:
                                                <?= h($n['created_at'] ?? '-') ?>
                                            </small>

                                            <!-- Tombol menuju halaman komentar -->
                                            <div class="mt-2">
                                                <a href="komentar.php"
                                                   class="btn btn-primary btn-sm">
                                                    Lihat Komentar
                                                </a>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>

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
