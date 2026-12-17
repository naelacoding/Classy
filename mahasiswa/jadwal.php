<?php

$data = $db->sql("
    SELECT j.*,

        (SELECT m.nama_matkul
         FROM matkul m
         WHERE m.id_matkul = j.id_matkul
        ) AS nama_matkul

    FROM jadwal j
    ORDER BY j.tanggal ASC, j.jam_mulai ASC
");

if (!is_array($data)) {
    $data = [];
}

if (!is_array($data)) $data = [];
?>
<main class="app-main">
    <div class="app-content-header"><div class="container-fluid"><h3 class="mb-0">Jadwal Kuliah</h3></div></div>
    <div class="app-content"><div class="container-fluid">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Daftar Pengingat Jadwal Kuliah</h3></div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead><tr><th>No.</th><th>Judul</th><th>Mata Kuliah</th><th>Tanggal</th><th>Waktu</th><th>Ruangan</th><th>Keterangan</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php if (!$data): ?>
                        <tr><td colspan="8" class="text-center">Belum ada jadwal kuliah.</td></tr>
                    <?php else: $no=1; foreach ($data as $d): ?>
                        <tr>
                            <td><?= $no++ ?></td><td><?= h($d['judul']) ?></td><td><?= h($d['nama_matkul']) ?></td>
                            <td><?= h($d['tanggal']) ?></td>
                            <td><?= h($d['jam_mulai']) ?> - <?= h($d['jam_selesai']) ?></td>
                            <td><?= h($d['ruangan']) ?></td><td><?= nl2br(h($d['keterangan'])) ?></td>
                            <td><a href="./?page=komentar&id=<?= (int)$d['id_jadwal'] ?>" class="btn btn-primary btn-sm"><i class="bi bi-chat-dots"></i> Komentar</a></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div></div>
</main>
