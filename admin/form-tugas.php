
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

// Mengambil ID tugas dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data tugas jika sedang edit
$edit = $id
    ? $db->get('tugas', ['id_tugas' => $id])
    : null;

// Jika data tidak ditemukan, kembali ke halaman tugas
if ($id && !$edit) {
    go('tugas.php');
}

// Mengambil daftar mata kuliah
$matkul = $db->show('matkul');

if (!is_array($matkul)) {
    $matkul = [];
}

// Menyiapkan variabel error
$error = '';

// Menentukan folder penyimpanan file tugas
$uploadDir = __DIR__ . '/../assets/tugas/';

// Memproses form ketika tombol simpan ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil ID admin dari session
    $id_user = (int) ($_SESSION['id_user'] ?? 0);

    // Mengambil data dari form
    $id_matkul = (int) ($_POST['id_matkul'] ?? 0);
    $judul_tugas = trim($_POST['judul_tugas'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $link_pengumpulan = trim($_POST['link_pengumpulan'] ?? '');
    $deadlineInput = $_POST['deadline'] ?? '';

    // Mengubah format datetime-local menjadi MySQL DATETIME
    $deadline = $deadlineInput
        ? str_replace('T', ' ', $deadlineInput) . ':00'
        : '';

    // Mempertahankan nama file lama jika tidak upload file baru
    $fileName = $edit['file_tugas'] ?? '';

    // Validasi data sebelum diproses
    if (!$id_user) {

        $error = 'ID admin tidak ditemukan. Silakan logout dan login kembali.';

    } elseif (!$id_matkul || !$judul_tugas || !$deadline) {

        $error = 'Mata kuliah, judul tugas, dan deadline wajib diisi.';

    } elseif (
        $link_pengumpulan &&
        !filter_var($link_pengumpulan, FILTER_VALIDATE_URL)
    ) {

        $error = 'Link pengumpulan harus berupa URL lengkap.';
    }

    // Memproses upload file tugas
    if (!$error && isset($_FILES['file_tugas'])) {

        $uploadError = $_FILES['file_tugas']['error'];

        // Memeriksa apakah pengguna memilih file
        if ($uploadError !== UPLOAD_ERR_NO_FILE) {

            // Memeriksa apakah proses upload berhasil
            if ($uploadError !== UPLOAD_ERR_OK) {

                $error = 'Upload file gagal. Periksa ukuran dan file yang dipilih.';

            } else {

                // Format file yang diperbolehkan
                $allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'zip'];

                // Mengambil ekstensi file
                $ext = strtolower(
                    pathinfo(
                        $_FILES['file_tugas']['name'],
                        PATHINFO_EXTENSION
                    )
                );

                // Memeriksa format file
                if (!in_array($ext, $allowed, true)) {

                    $error = 'Format file harus PDF, DOC, DOCX, PPT, PPTX, atau ZIP.';

                // Memeriksa ukuran file maksimal 10 MB
                } elseif ($_FILES['file_tugas']['size'] > 10 * 1024 * 1024) {

                    $error = 'Ukuran file maksimal 10 MB.';

                } else {

                    // Membuat folder jika belum tersedia
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0775, true);
                    }

                    // Membuat nama file baru agar tidak bentrok
                    $newName = 'tugas_' . date('YmdHis') . '_' .
                        bin2hex(random_bytes(4)) . '.' . $ext;

                    // Memindahkan file ke folder penyimpanan
                    if (
                        move_uploaded_file(
                            $_FILES['file_tugas']['tmp_name'],
                            $uploadDir . $newName
                        )
                    ) {

                        $fileName = $newName;

                    } else {

                        $error = 'File tidak dapat disimpan ke folder assets/tugas.';
                    }
                }
            }
        }
    }

    // Menyimpan data tugas ke database jika tidak ada error
    if (!$error) {

        // Menyusun data yang akan disimpan
        $data = [
            'id_user' => $id_user,
            'id_matkul' => $id_matkul,
            'judul_tugas' => $judul_tugas,
            'deskripsi' => $deskripsi,
            'file_tugas' => $fileName,
            'link_pengumpulan' => $link_pengumpulan,
            'deadline' => $deadline
        ];

        // Memperbarui data jika sedang edit
        if ($id) {

            $ok = $db->save(
                'tugas',
                $data,
                ['id_tugas' => $id]
            );

            $pesan = 'Data tugas berhasil diperbarui.';

        } else {

            // Menambahkan data tugas baru
            $ok = $db->insert('tugas', $data);

            $pesan = 'Tugas baru berhasil ditambahkan.';
        }

        // Memeriksa hasil penyimpanan
        if ($ok) {

            // Menghapus file lama setelah file baru berhasil disimpan
            $oldFile = $edit['file_tugas'] ?? '';

            if (
                $id &&
                $oldFile &&
                $fileName !== $oldFile &&
                is_file($uploadDir . basename($oldFile))
            ) {
                unlink($uploadDir . basename($oldFile));
            }

            // Menyimpan pesan berhasil
            $_SESSION['flash'] = $pesan;

            // Kembali ke halaman daftar tugas
            go('tugas.php');

        } else {

            $error = 'Data tugas gagal disimpan. Periksa database.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $id ? 'Edit Tugas' : 'Upload Tugas' ?> | CLASSY</title>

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
                        <a href="jadwal.php" class="nav-link">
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
                        <a href="tugas.php" class="nav-link active">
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
                <h3><?= $id ? 'Edit Data Tugas' : 'Upload Tugas' ?></h3>
                <p class="text-muted">
                    Kelola tugas dan informasi pengumpulan untuk mahasiswa.
                </p>
            </div>
        </div>

        <!-- Form tugas -->
        <div class="app-content">

            <div class="container-fluid">

                <div class="card card-primary">

                    <div class="card-header">
                        <h3 class="card-title">
                            <?= $id ? 'Edit Data Tugas' : 'Form Upload Tugas' ?>
                        </h3>
                    </div>

                    <form method="post" enctype="multipart/form-data">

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

                            <!-- Input judul tugas -->
                            <div class="mb-3">

                                <label class="form-label required">
                                    Judul Tugas
                                </label>

                                <input
                                    type="text"
                                    name="judul_tugas"
                                    class="form-control"
                                    required
                                    value="<?= h($_POST['judul_tugas'] ?? $edit['judul_tugas'] ?? '') ?>"
                                    placeholder="Contoh: Tugas Praktikum PHP"
                                >

                            </div>

                            <!-- Input deskripsi tugas -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Deskripsi / Instruksi
                                </label>

                                <textarea
                                    name="deskripsi"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Masukkan instruksi tugas..."
                                ><?= h($_POST['deskripsi'] ?? $edit['deskripsi'] ?? '') ?></textarea>

                            </div>

                            <!-- Input deadline dan file tugas -->
                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label required">
                                        Deadline
                                    </label>

                                    <input
                                        type="datetime-local"
                                        name="deadline"
                                        class="form-control"
                                        required
                                        value="<?= h($_POST['deadline'] ?? (!empty($edit['deadline']) ? date('Y-m-d\TH:i', strtotime($edit['deadline'])) : '')) ?>"
                                    >

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        File Tugas (Maks. 10 MB)
                                    </label>

                                    <input
                                        type="file"
                                        name="file_tugas"
                                        class="form-control"
                                        accept=".pdf,.doc,.docx,.ppt,.pptx,.zip"
                                    >

                                    <!-- Menampilkan file yang sudah diupload -->
                                    <?php if (!empty($edit['file_tugas'])): ?>

                                        <small class="text-muted">
                                            File saat ini:
                                            <?= h($edit['file_tugas']) ?>
                                        </small>

                                    <?php endif; ?>

                                </div>

                            </div>

                            <!-- Input link pengumpulan -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Link Pengumpulan
                                </label>

                                <input
                                    type="url"
                                    name="link_pengumpulan"
                                    class="form-control"
                                    value="<?= h($_POST['link_pengumpulan'] ?? $edit['link_pengumpulan'] ?? '') ?>"
                                    placeholder="https://forms.gle/..."
                                >

                            </div>

                        </div>

                        <!-- Tombol simpan dan kembali -->
                        <div class="card-footer">

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-cloud-arrow-up"></i>
                                Simpan Tugas
                            </button>

                            <a href="tugas.php" class="btn btn-secondary">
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
