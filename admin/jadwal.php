
<?php

session_start();

require_once __DIR__ . '/../config.php';

// Membuat objek database
$db = new Database();

// Mengecek apakah admin sudah login
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}



function h($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}


$data = $db->sql("
    SELECT j.*,
        (
            SELECT m.nama_matkul
            FROM matkul m
            WHERE m.id_matkul = j.id_matkul
        ) AS nama_matkul
    FROM jadwal j
    ORDER BY j.tanggal ASC, j.jam_mulai ASC
");

if (!is_array($data)) {
    $data = [];
}


function admin_header($judul = 'Dashboard Admin') {
    $nama = $_SESSION['nama'] ?? 'Admin';
    ?>

    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($judul) ?> | CLASSY</title>

        <!-- Bootstrap Icons -->
        <link rel="stylesheet"
              href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

        <!-- AdminLTE CSS -->
        <link rel="stylesheet" href="../assets/css/adminlte.css">
    </head>

    <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

        <!-- NAVBAR -->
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
                        <a href="jadwal.php" class="nav-link active">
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

        <!-- KONTEN UTAMA -->
        <main class="app-main">

            <div class="app-content-header">
                <div class="container-fluid">
                    <h3 class="mb-0"><?= htmlspecialchars($judul) ?></h3>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

    <?php
}


function admin_footer() {
    ?>

                </div>
            </div>

        </main>

        <!-- FOOTER -->
        <footer class="app-footer">
            <strong>CLASSY</strong> - Pengingat Jadwal dan Tugas Kuliah.
        </footer>

    </div>

    <!-- AdminLTE JS -->
    <script src="../assets/js/adminlte.js"></script>

    </body>
    </html>

    <?php
}


admin_header('Pengingat Jadwal');
?>

<div class="card">

    <!-- HEADER CARD -->
    <div class="card-header">
        <h3 class="card-title">Daftar Pengingat Jadwal</h3>

        <a href="form-jadwal.php"
           class="btn btn-primary btn-sm float-end">
            <i class="bi bi-plus-lg"></i> Tambah Jadwal
        </a>
    </div>

    <!-- BODY CARD -->
    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul</th>
                    <th>Keterangan</th>
                    <th>Mata Kuliah</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Ruangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($data)): ?>

                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada jadwal.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php $no = 1; ?>

                    <?php foreach ($data as $d): ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td><?= h($d['judul']) ?></td>

                            <td><?= h($d['keterangan']) ?></td>

                            <td><?= h($d['nama_matkul']) ?></td>

                            <td><?= h($d['tanggal']) ?></td>

                            <td>
                                <?= h($d['jam_mulai']) ?>
                                -
                                <?= h($d['jam_selesai']) ?>
                            </td>

                            <td><?= h($d['ruangan']) ?></td>

                            <td class="text-nowrap">

                                <!-- TOMBOL EDIT -->
                                <a class="btn btn-warning btn-sm"
                                   href="form-jadwal.php?id=<?= (int)$d['id_jadwal'] ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <!-- TOMBOL HAPUS -->
                                <a class="btn btn-danger btn-sm"
                                   onclick="return confirm('Hapus jadwal ini?')"
                                   href="delete-jadwal.php?id=<?= (int)$d['id_jadwal'] ?>">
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

<?php
// Menutup tampilan halaman
admin_footer();
?>
