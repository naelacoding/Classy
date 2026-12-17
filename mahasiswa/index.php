<?php
error_reporting(0);
session_start();

if (empty($_SESSION['mahasiswa'])) {
    header("Location: ../index.php");
    exit;
}

date_default_timezone_set("Asia/Jakarta");
require_once '../config.php';
$db = new Database();

function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function go($url) {
    header("Location: " . $url);
    exit;
}

$nama = $_SESSION['user'] ?? 'Mahasiswa';
$page = $_GET['page'] ?? 'dashboard';

$judulHalaman = [
    'dashboard' => 'Dashboard Mahasiswa',
    'jadwal' => 'Jadwal Kuliah',
    'tugas' => 'Tugas Kuliah',
    'notifikasi' => 'Notifikasi',
    'komentar' => 'Komentar Mahasiswa'
];
$title = $judulHalaman[$page] ?? 'Dashboard Mahasiswa';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> | CLASSY</title>
    <link rel="preload" href="../assets/css/adminlte.css" as="style">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <style>
        .table td, .table th { vertical-align: middle; }
        .card { margin-bottom: 20px; }
    </style>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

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
                    <span class="nav-link">
                        <i class="bi bi-person-circle"></i> <?= h($nama) ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="../logout.php">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="./" class="brand-link">
                <span class="brand-text fw-bold fs-4">CLASSY</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2" aria-label="Navigasi utama">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false">
                    <li class="nav-item">
                        <a href="./?page=dashboard" class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="./?page=jadwal" class="nav-link <?= $page === 'jadwal' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-calendar-week"></i><p>Jadwal Kuliah</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="./?page=tugas" class="nav-link <?= $page === 'tugas' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-journal-text"></i><p>Tugas Kuliah</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="./?page=notifikasi" class="nav-link <?= $page === 'notifikasi' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-bell"></i><p>Notifikasi</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="./?page=komentar" class="nav-link <?= $page === 'komentar' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-chat-dots"></i><p>Komentar</p>
                        </a>
                    </li>
                    <li class="nav-item mt-2">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i><p>Logout</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <?php require_once 'route.php'; ?>

    <footer class="app-footer">
        <strong>CLASSY &copy; <?= date('Y') ?></strong>
        <span class="float-end d-none d-sm-inline">Pengingat Jadwal dan Tugas Kuliah</span>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="../assets/js/adminlte.js"></script>
</body>
</html>
