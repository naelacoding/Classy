
<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Menghubungkan langsung ke config.php
require_once __DIR__ . '/../config.php';

// Membuat objek database
$db = new Database();

// Mengecek apakah yang login adalah admin
if (empty($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

// Mengambil nama admin
$nama = $_SESSION['nama'] ?? 'Admin';

// Fungsi untuk mengamankan output
function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}



$jumlahMahasiswa = count($db->sql("
    SELECT id_user FROM users
    WHERE role = 'mahasiswa'
"));

$jumlahMatkul = count($db->show('matkul'));

$jumlahJadwal = count($db->show('jadwal'));

$jumlahTugas = count($db->show('tugas'));




$jadwalTerbaru = $data = $db->sql("
    SELECT j.*,
        (
            SELECT m.nama_matkul
            FROM matkul m
            WHERE m.id_matkul = j.id_matkul
        ) AS nama_matkul
    FROM jadwal j
    ORDER BY j.tanggal ASC, j.jam_mulai ASC
");


$tugasTerbaru = $data = $db->sql("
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

?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>CLASSY | Dashboard Admin</title>

    <!-- CSS AdminLTE -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- ======================================
         5. NAVBAR
    ======================================= -->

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
                        <a href="dashboard.php" class="nav-link active">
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


    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <div class="row">

                    <div class="col-sm-6">
                        <h3 class="mb-0">Dashboard Admin</h3>
                    </div>

                    

                </div>

            </div>

        </div>


        <div class="app-content">

            <div class="container-fluid">


                <div class="row">

                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-primary">

                            <div class="inner">
                                <h3><?= $jumlahMahasiswa ?></h3>
                                <p>Mahasiswa</p>
                            </div>

                            <i class="small-box-icon bi bi-people"></i>

                            <a href="komentar.php" class="small-box-footer link-light">
                                Lihat aktivitas
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>


                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-success">

                            <div class="inner">
                                <h3><?= $jumlahMatkul ?></h3>
                                <p>Mata Kuliah</p>
                            </div>

                            <i class="small-box-icon bi bi-book"></i>

                            <a href="matkul.php" class="small-box-footer link-light">
                                Lihat mata kuliah
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>


                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-warning">

                            <div class="inner">
                                <h3><?= $jumlahJadwal ?></h3>
                                <p>Pengingat Jadwal</p>
                            </div>

                            <i class="small-box-icon bi bi-calendar-week"></i>

                            <a href="jadwal.php" class="small-box-footer link-dark">
                                Kelola jadwal
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>


                    <div class="col-lg-3 col-6">

                        <div class="small-box text-bg-danger">

                            <div class="inner">
                                <h3><?= $jumlahTugas ?></h3>
                                <p>Tugas Kuliah</p>
                            </div>

                            <i class="small-box-icon bi bi-journal-text"></i>

                            <a href="tugas.php" class="small-box-footer link-light">
                                Kelola tugas
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                </div>



                <div class="row">

                    <!-- Tabel Jadwal Terbaru -->
                    <div class="col-lg-7">

                        <div class="card">

                            <div class="card-header">

                                <h3 class="card-title fw-semibold">
                                    Jadwal Terbaru
                                </h3>

                                <a
                                    href="form-jadwal.php"
                                    class="btn btn-primary btn-sm float-end"
                                >
                                    <i class="bi bi-plus-lg"></i>
                                    Tambah Jadwal
                                </a>

                            </div>

                            <div class="card-body table-responsive">

                                <table class="table table-bordered table-striped">

                                    <thead>
                                        <tr>
                                            <th>Jadwal</th>
                                            <th>Mata Kuliah</th>
                                            <th>Tanggal</th>
                                            <th>Jam</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php if (!$jadwalTerbaru): ?>

                                            <tr>
                                                <td colspan="4" class="text-center">
                                                    Belum ada jadwal.
                                                </td>
                                            </tr>

                                        <?php else: ?>

                                            <?php foreach ($jadwalTerbaru as $j): ?>

                                                <tr>
                                                    <td><?= h($j['judul']) ?></td>
                                                    <td><?= h($j['nama_matkul']) ?></td>
                                                    <td><?= h($j['tanggal']) ?></td>
                                                    <td><?= h($j['jam_mulai']) ?></td>
                                                </tr>

                                            <?php endforeach; ?>

                                        <?php endif; ?>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>


                    <!-- Tabel Deadline Tugas -->
                    <div class="col-lg-5">

                        <div class="card">

                            <div class="card-header">

                                <h3 class="card-title fw-semibold">
                                    Deadline Tugas Terdekat
                                </h3>

                                <a
                                    href="form-tugas.php"
                                    class="btn btn-success btn-sm float-end"
                                >
                                    <i class="bi bi-plus-lg"></i>
                                    Tambah Tugas
                                </a>

                            </div>

                            <div class="card-body table-responsive">

                                <table class="table table-bordered">

                                    <thead>
                                        <tr>
                                            <th>Tugas</th>
                                            <th>Deadline</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php if (!$tugasTerbaru): ?>

                                            <tr>
                                                <td colspan="2" class="text-center">
                                                    Belum ada tugas.
                                                </td>
                                            </tr>

                                        <?php else: ?>

                                            <?php foreach ($tugasTerbaru as $t): ?>

                                                <tr>

                                                    <td>
                                                        <?= h($t['judul_tugas']) ?>

                                                        <br>

                                                        <small class="text-secondary">
                                                            <?= h($t['nama_matkul']) ?>
                                                        </small>
                                                    </td>

                                                    <td>
                                                        <?= h($t['deadline']) ?>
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

            </div>

        </div>

    </main>


   
    <footer class="app-footer">

        <strong>
            Copyright &copy; 2026 CLASSY.
        </strong>

        All rights reserved.

    </footer>

</div>



<script src="../assets/js/adminlte.js"></script>

</body>
</html>
