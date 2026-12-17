
<?php

$p = $_GET['page'] ?? '';

switch ($p) {

    case 'jadwal':
        require_once 'jadwal.php';
        break;

    case 'tugas':
        require_once 'tugas.php';
        break;

    case 'notifikasi':
        require_once 'notifikasi.php';
        break;

    case 'komentar':
        require_once 'komentar.php';
        break;

    default:
        require_once 'dasboard.php';
        break;
}
?>
