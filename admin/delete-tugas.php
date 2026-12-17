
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

// Mengambil ID tugas dari URL
$id = (int) ($_GET['id'] ?? 0);

// Memeriksa apakah ID tugas valid
if ($id > 0) {

    // Mengambil data tugas berdasarkan ID
    $data = $db->get('tugas', [
        'id_tugas' => $id
    ]);

    // Menghapus file tugas dari folder penyimpanan jika tersedia
    if ($data && !empty($data['file_tugas'])) {

        // Menentukan lokasi file tugas
        $path = __DIR__ . '/../assets/tugas/' . basename($data['file_tugas']);

        // Memeriksa keberadaan file sebelum menghapusnya
        if (is_file($path)) {
            unlink($path);
        }
    }

    // Menghapus data tugas dari database
    $db->del('tugas', [
        'id_tugas' => $id
    ]);

    // Menyimpan pesan berhasil
    $_SESSION['flash'] = 'Tugas berhasil dihapus.';

} else {

    // Pesan jika ID tidak valid
    $_SESSION['flash'] = 'ID tugas tidak valid.';
}

// Kembali ke halaman daftar tugas
header("Location: tugas.php");
exit;
?>
