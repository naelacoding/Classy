
<?php


session_start();

require_once __DIR__ . '/../config.php';

$db = new Database();

// Memeriksa login admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}



function h($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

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
                        <a href="komentar.php" class="nav-link active">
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



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_balasan'])) {

    $id_komentar = (int)($_POST['id_komentar'] ?? 0);
    $isi_balasan = trim($_POST['isi_balasan'] ?? '');
    $id_admin = (int)($_SESSION['id_user'] ?? 0);

    if ($id_komentar > 0 && $isi_balasan !== '' && $id_admin > 0) {

        // Memastikan komentar tersedia
        $cek = $db->sql("
            SELECT id_komentar
            FROM komentar
            WHERE id_komentar = $id_komentar
        ");

        if ($cek) {

            // Menyimpan balasan admin
            $hasil = $db->insert('balasan_komentar', [
                'id_komentar' => $id_komentar,
                'id_user' => $id_admin,
                'isi_balasan' => $isi_balasan
            ]);

            if ($hasil) {

                // Mengambil mahasiswa pemilik komentar
                $pemilik = $db->sql("
                    SELECT id_user
                    FROM komentar
                    WHERE id_komentar = $id_komentar
                ");

                $id_penerima = (int)($pemilik[0]['id_user'] ?? 0);

                // Mengirim notifikasi kepada mahasiswa
                if ($id_penerima > 0) {
                    $db->insert('notifikasi', [
                        'id_user' => $id_penerima,
                        'judul' => 'Balasan Komentar Baru',
                        'pesan' => 'Admin telah membalas komentar kamu: ' . $isi_balasan,
                        'id_komentar' => $id_komentar,
                        'jenis' => 'komentar',
                        'status' => 'belum_dibaca'
                    ]);
                }

                $_SESSION['flash'] = 'Balasan berhasil dikirim.';

            } else {
                $_SESSION['flash'] = 'Balasan gagal disimpan.';
            }

        } else {
            $_SESSION['flash'] = 'Komentar tidak ditemukan.';
        }

    } else {
        $_SESSION['flash'] = 'Balasan tidak boleh kosong atau sesi admin tidak tersedia.';
    }

    go('komentar.php');
}



$data = $db->sql("
    SELECT
        k.id_komentar,
        k.id_user,
        k.isi_komentar,
        k.created_at,

        (SELECT u.user
         FROM users u
         WHERE u.id_user = k.id_user
        ) AS nama_mahasiswa,

        (SELECT m.nama_matkul
         FROM matkul m
         WHERE m.id_matkul = (
             SELECT j.id_matkul
             FROM jadwal j
             WHERE j.id_jadwal = k.id_jadwal
         )
        ) AS nama_matkul,

        (SELECT j.tanggal
         FROM jadwal j
         WHERE j.id_jadwal = k.id_jadwal
        ) AS tanggal,

        (SELECT j.jam_mulai
         FROM jadwal j
         WHERE j.id_jadwal = k.id_jadwal
        ) AS jam_mulai,

        (SELECT j.jam_selesai
         FROM jadwal j
         WHERE j.id_jadwal = k.id_jadwal
        ) AS jam_selesai,

        (SELECT j.ruangan
         FROM jadwal j
         WHERE j.id_jadwal = k.id_jadwal
        ) AS ruangan

    FROM komentar k
    ORDER BY k.created_at DESC
");

if (!is_array($data)) {
    $data = [];
}


if (!is_array($data)) {
    $data = [];
}

admin_header('Komentar Mahasiswa');
?>

<!-- PESAN BERHASIL ATAU GAGAL -->
<?php if (!empty($_SESSION['flash'])): ?>

    <div class="alert alert-info">
        <?= h($_SESSION['flash']) ?>
    </div>

    <?php unset($_SESSION['flash']); ?>

<?php endif; ?>


<!-- TABEL KOMENTAR -->
<div class="card">

    <div class="card-header">
        <h3 class="card-title">Komentar Mahasiswa</h3>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Mahasiswa</th>
                    <th>Mata Kuliah</th>
                    <th>Tanggal Jadwal</th>
                    <th>Jam</th>
                    <th>Ruangan</th>
                    <th>Komentar</th>
                    <th>Tanggal Komentar</th>
                    <th>Balas Komentar</th>
                </tr>
            </thead>

            <tbody>

            <?php if (empty($data)): ?>

                <tr>
                    <td colspan="9" class="text-center">
                        Belum ada komentar mahasiswa.
                    </td>
                </tr>

            <?php else: ?>

                <?php $no = 1; ?>

                <?php foreach ($data as $d): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td>
                            <?= h($d['nama_mahasiswa'] ?? 'Mahasiswa') ?>
                        </td>

                        <td>
                            <?= h($d['nama_matkul'] ?? '-') ?>
                        </td>

                        <td>
                            <?= h($d['tanggal'] ?? '-') ?>
                        </td>

                        <td>
                            <?= h($d['jam_mulai'] ?? '-') ?>
                            -
                            <?= h($d['jam_selesai'] ?? '-') ?>
                        </td>

                        <td>
                            <?= h($d['ruangan'] ?? '-') ?>
                        </td>

                        <td>
                            <?= nl2br(h($d['isi_komentar'])) ?>
                        </td>

                        <td>
                            <?= h($d['created_at']) ?>
                        </td>

                        <!-- BALASAN ADMIN -->
                        <td style="min-width:220px">

                            <?php
                            $id_k = (int)$d['id_komentar'];

                            // Mengambil balasan komentar
                            $balasan = $db->sql("
                                SELECT
                                    b.*,

                                    (SELECT u.user
                                     FROM users u
                                     WHERE u.id_user = b.id_user
                                    ) AS nama_admin

                                FROM balasan_komentar b
                                WHERE b.id_komentar = $id_k
                                ORDER BY b.created_at ASC
                            ");


                            if (!is_array($balasan)) {
                                $balasan = [];
                            }
                            ?>

                            <!-- MENAMPILKAN BALASAN -->
                            <?php foreach ($balasan as $b): ?>

                                <div class="alert alert-success p-2 mb-2">

                                    <strong>
                                        <?= h($b['nama_admin'] ?? 'Admin') ?>
                                    </strong>

                                    <p class="mb-1">
                                        <?= nl2br(h($b['isi_balasan'])) ?>
                                    </p>

                                    <small>
                                        <?= h($b['created_at']) ?>
                                    </small>

                                </div>

                            <?php endforeach; ?>

                            <!-- FORM BALASAN -->
                            <form method="POST">

                                <input type="hidden"
                                       name="id_komentar"
                                       value="<?= $id_k ?>">

                                <textarea
                                    name="isi_balasan"
                                    class="form-control mb-2"
                                    rows="2"
                                    placeholder="Tulis balasan admin..."
                                    required></textarea>

                                <button type="submit"
                                        name="kirim_balasan"
                                        class="btn btn-primary btn-sm">

                                    <i class="bi bi-reply"></i>
                                    Kirim Balasan

                                </button>

                            </form>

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
