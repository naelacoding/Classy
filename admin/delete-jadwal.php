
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

// Mengambil ID jadwal dari URL
$id = (int) ($_GET['id'] ?? 0);

// Memeriksa apakah ID jadwal valid
if ($id > 0) {

    // Menghapus jadwal berdasarkan ID
    $db->del('jadwal', [
        'id_jadwal' => $id
    ]);

    // Menyimpan pesan berhasil
    $_SESSION['flash'] = 'Jadwal berhasil dihapus.';

} else {

    // Menyimpan pesan jika ID tidak valid
    $_SESSION['flash'] = 'ID jadwal tidak valid.';
}

// Kembali ke halaman daftar jadwal
header("Location: jadwal.php");
exit;
?>
