
<?php


session_start();

// Memanggil config.php secara langsung
require_once __DIR__ . '/../config.php';

// Membuat objek database
$db = new Database();

// Memeriksa login admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}



// Mengamankan output HTML
function h($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

// Mengarahkan halaman
function go($halaman) {
    header("Location: " . $halaman);
    exit;
}


function admin_header($judul = 'Dashboard Admin') {
    $nama = $_SESSION['nama'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= h($judul) ?> | CLASSY</title>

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
                        <a href="matkul.php" class="nav-link active">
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
                <h3><?= h($judul) ?></h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

<?php
}

// ==================================================
// 4. FOOTER ADMINLTE
// ==================================================

function admin_footer() {
?>

            </div>
        </div>

    </main>

    <footer class="app-footer">
        <strong>CLASSY</strong> - Pengingat Jadwal dan Tugas Kuliah.
    </footer>

</div>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>

<?php
}

// ==================================================
// 5. PROSES TAMBAH MATA KULIAH
// ==================================================

if (isset($_POST['tambah'])) {

    // Mengambil data dari form
    $nama = trim($_POST['nama_matkul'] ?? '');
    $dosen = trim($_POST['dosen'] ?? '');

    // Memeriksa nama mata kuliah
    if ($nama !== '') {

        // Menyimpan data ke tabel matkul
        $hasil = $db->insert("matkul", [
            'nama_matkul' => $nama,
            'dosen' => $dosen
        ]);

        // Memberikan pesan berdasarkan hasil penyimpanan
        $_SESSION['flash'] = $hasil
            ? 'Mata kuliah berhasil ditambahkan.'
            : 'Mata kuliah gagal ditambahkan.';

    } else {
        $_SESSION['flash'] = 'Nama mata kuliah wajib diisi.';
    }

    // Kembali ke halaman mata kuliah
    go('matkul.php');
}

// ==================================================
// 6. MENGAMBIL DATA MATA KULIAH
// ==================================================

$data_matkul = $db->show("matkul");

if (!is_array($data_matkul)) {
    $data_matkul = [];
}



admin_header("Data Mata Kuliah");
?>

<!-- PESAN BERHASIL ATAU GAGAL -->
<?php if (!empty($_SESSION['flash'])): ?>

    <div class="alert alert-info">
        <?= h($_SESSION['flash']) ?>
    </div>

    <?php unset($_SESSION['flash']); ?>

<?php endif; ?>


<!-- FORM TAMBAH MATA KULIAH -->
<div class="card mb-4">

    <div class="card-header">
        <h3 class="card-title">Tambah Mata Kuliah</h3>
    </div>

    <div class="card-body">

        <form method="POST">

            <!-- NAMA MATA KULIAH -->
            <div class="mb-3">
                <label class="form-label">Nama Mata Kuliah</label>

                <input type="text"
                       name="nama_matkul"
                       class="form-control"
                       placeholder="Masukkan nama mata kuliah"
                       required>
            </div>

            <!-- NAMA DOSEN -->
            <div class="mb-3">
                <label class="form-label">Nama Dosen</label>

                <input type="text"
                       name="dosen"
                       class="form-control"
                       placeholder="Masukkan nama dosen">
            </div>

            <!-- TOMBOL TAMBAH -->
            <button type="submit"
                    name="tambah"
                    class="btn btn-primary">

                <i class="bi bi-plus-lg"></i>
                Tambah Mata Kuliah

            </button>

        </form>

    </div>
</div>


<!-- DAFTAR MATA KULIAH -->
<div class="card">

    <div class="card-header">
        <h3 class="card-title">Daftar Mata Kuliah</h3>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Mata Kuliah</th>
                    <th>Dosen</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($data_matkul)): ?>

                    <tr>
                        <td colspan="3" class="text-center">
                            Belum ada mata kuliah.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php $no = 1; ?>

                    <?php foreach ($data_matkul as $m): ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <?= h($m['nama_matkul']) ?>
                            </td>

                            <td>
                                <?= h($m['dosen'] ?? '-') ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>
</div>

<?php
// Menutup halaman admin
admin_footer();
?>
