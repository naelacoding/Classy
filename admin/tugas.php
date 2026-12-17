
<?php
// Memulai session
session_start();

// Menghubungkan langsung ke config.php
require_once __DIR__ . '/../config.php';

// Membuat objek database
$db = new Database();

// Memeriksa login admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}


// Fungsi untuk mengamankan output
function h($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}


// Mengambil data tugas dan nama mata kuliah

$data = $db->sql("
    SELECT
        t.*,

        (SELECT m.nama_matkul
         FROM matkul m
         WHERE m.id_matkul = t.id_matkul
        ) AS nama_matkul

    FROM tugas t
    ORDER BY t.deadline ASC
");

if (!is_array($data)) {
    $data = [];
}


// Memastikan hasil query berupa array
if (!is_array($data)) {
    $data = [];
}


?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Tugas | CLASSY</title>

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
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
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
                        <a href="dashboard.php" class="nav-link ">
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
                        <a href="tugas.php" class="nav-link active">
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
                        <a href="notifikasi.php" class="nav-link">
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
                <h3>Data Tugas</h3>
                <p class="text-muted">
                    Kelola tugas kuliah yang diberikan kepada mahasiswa.
                </p>
            </div>
        </div>

        <!-- Isi halaman -->
        <div class="app-content">

            <div class="container-fluid">

                <div class="card">

                    <!-- Header tabel dan tombol upload -->
                    <div class="card-header">

                        <h3 class="card-title">
                            Daftar Tugas Kuliah
                        </h3>

                        <a href="form-tugas.php"
                           class="btn btn-primary btn-sm float-end">
                            <i class="bi bi-plus-lg"></i>
                            Upload Tugas
                        </a>

                    </div>

                    <!-- Tabel daftar tugas -->
                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Tugas</th>
                                    <th>Keterangan</th>
                                    <th>Mata Kuliah</th>
                                    <th>Deadline</th>
                                    <th>File</th>
                                    <th>Link Pengumpulan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (empty($data)): ?>

                                    <!-- Pesan jika belum ada tugas -->
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            Belum ada tugas.
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($data as $d): ?>

                                        <tr>

                                            <td><?= $no++ ?></td>

                                            <td>
                                                <?= h($d['judul_tugas'] ?? '-') ?>
                                            </td>

                                            <td>
                                                <?= h($d['deskripsi'] ?? '-') ?>
                                            </td>

                                            <td>
                                                <?= h($d['nama_matkul'] ?? '-') ?>
                                            </td>

                                            <td>
                                                <?= h($d['deadline'] ?? '-') ?>
                                            </td>

                                            <!-- Link file tugas -->
                                            <td>
                                                <?php if (!empty($d['file_tugas'])): ?>

                                                    <a href="../assets/tugas/<?= rawurlencode($d['file_tugas']) ?>"
                                                       target="_blank"
                                                       rel="noopener">
                                                        Lihat file
                                                    </a>

                                                <?php else: ?>

                                                    -

                                                <?php endif; ?>
                                            </td>

                                            <!-- Link pengumpulan tugas -->
                                            <td>
                                                <?php if (!empty($d['link_pengumpulan'])): ?>

                                                    <a href="<?= h($d['link_pengumpulan']) ?>"
                                                       target="_blank"
                                                       rel="noopener">
                                                        Buka link
                                                    </a>

                                                <?php else: ?>

                                                    -

                                                <?php endif; ?>
                                            </td>

                                            <!-- Tombol edit dan hapus -->
                                            <td class="text-nowrap">

                                                <a class="btn btn-warning btn-sm"
                                                   href="form-tugas.php?id=<?= (int) $d['id_tugas'] ?>">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                <a class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Hapus tugas ini?')"
                                                   href="delete-tugas.php?id=<?= (int) $d['id_tugas'] ?>">
                                                    <i class="bi bi-trash"></i>
                                                </a>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </tbody>

                        </table>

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
