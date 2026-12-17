
<?php
$id_user = (int)($_SESSION['id_user'] ?? 0);

// Mengambil jadwal
$jadwal = $db->sql("
    SELECT id_jadwal, judul, tanggal, jam_mulai, ruangan,
           keterangan, created_at
    FROM jadwal
    ORDER BY created_at DESC
");

// Mengambil tugas
$tugas = $db->sql("
    SELECT id_tugas, judul_tugas, deskripsi, deadline, created_at
    FROM tugas
    ORDER BY created_at DESC
");

// Mengambil notifikasi balasan komentar
$balasan = $db->sql("
    SELECT n.*
    FROM notifikasi n
    WHERE n.id_user = $id_user
      AND n.jenis = 'komentar'
    ORDER BY n.created_at DESC
");

// Memastikan hasil query berbentuk array
if (!is_array($jadwal)) $jadwal = [];
if (!is_array($tugas)) $tugas = [];
if (!is_array($balasan)) $balasan = [];

// Menambahkan jenis notifikasi jadwal
foreach ($jadwal as &$j) {
    $j['jenis'] = 'jadwal';
}
unset($j);

// Menambahkan jenis notifikasi tugas
foreach ($tugas as &$t) {
    $t['jenis'] = 'tugas';
}
unset($t);

// Menggabungkan semua notifikasi
$notifikasi = array_merge($jadwal, $tugas, $balasan);

// Mengurutkan dari yang terbaru
usort($notifikasi, function ($a, $b) {
    return strtotime($b['created_at'] ?? '1970-01-01')
        <=> strtotime($a['created_at'] ?? '1970-01-01');
});

// Menghitung notifikasi yang belum dibaca
$belum_dibaca = 0;

foreach ($balasan as $b) {
    if (($b['status'] ?? '') == 'belum_dibaca') {
        $belum_dibaca++;
    }
}
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Notifikasi</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-bell"></i>
                        Pemberitahuan Terbaru
                    </h3>
                </div>

                <div class="card-body">

                    <p>
                        Notifikasi balasan belum dibaca:
                        <strong><?= $belum_dibaca ?></strong>
                    </p>

                    <?php if (empty($notifikasi)): ?>

                        <div class="alert alert-info">
                            Belum ada notifikasi terbaru.
                        </div>

                    <?php else: ?>

                        <?php foreach ($notifikasi as $n): ?>

                            <div class="alert alert-light border">

                                <?php if ($n['jenis'] == 'jadwal'): ?>

                                    <h5>
                                        <i class="bi bi-calendar-event text-primary"></i>
                                        Pengingat Jadwal Baru
                                    </h5>

                                    <strong><?= h($n['judul']) ?></strong>

                                    <p><?= h($n['keterangan'] ?? '') ?></p>

                                     <small class="text-muted">
                                        <?= h($n['created_at'] ?? '') ?>
                                    </small>

                                    <div class="mt-2">
                                        <a href="./?page=jadwal"
                                           class="btn btn-primary btn-sm">
                                            Lihat Jadwal
                                        </a>
                                    </div>

                                <?php elseif ($n['jenis'] == 'tugas'): ?>

                                    <h5>
                                        <i class="bi bi-journal-text text-success"></i>
                                        Tugas Baru Tersedia
                                    </h5>

                                    <strong><?= h($n['judul_tugas']) ?></strong>

                                    <p><?= h($n['deskripsi'] ?? '') ?></p>

                                     <small class="text-muted">
                                        <?= h($n['created_at'] ?? '') ?>
                                    </small>

                                    <div class="mt-2">
                                        <a href="./?page=tugas"
                                           class="btn btn-success btn-sm">
                                            Lihat Tugas
                                        </a>
                                    </div>

                                <?php else: ?>

                                    <h5>
                                        <i class="bi bi-chat-dots text-info"></i>
                                        <?= h($n['judul'] ?? 'Balasan Komentar') ?>
                                    </h5>

                                    <p><?= h($n['pesan'] ?? '') ?></p>

                                    <small class="text-muted">
                                        <?= h($n['created_at'] ?? '') ?>
                                    </small>

                                    <div class="mt-2">
                                        <?php if (($n['status'] ?? '') == 'belum_dibaca'): ?>
                                            <span class="badge bg-warning text-dark">
                                                Belum Dibaca
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                Sudah Dibaca
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="mt-2">
                                        <a href="./?page=komentar&id_komentar=<?= (int)$n['id_komentar'] ?>&notifikasi=<?= (int)$n['id_notifikasi'] ?>#balasan-<?= (int)$n['id_komentar'] ?>"
                                           class="btn btn-info btn-sm">
                                            Lihat Balasan
                                        </a>
                                    </div>

                                <?php endif; ?>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>

</main>
