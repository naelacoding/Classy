<?php

$data = $db->sql("
    SELECT t.*,

        (SELECT m.nama_matkul
         FROM matkul m
         WHERE m.id_matkul = t.id_matkul
        ) AS nama_matkul

    FROM tugas t
    ORDER BY t.deadline ASC
");

if (!is_array($data)) {
    $data = [];
}

if (!is_array($data)) $data = [];
?>
<main class="app-main">
    <div class="app-content-header"><div class="container-fluid"><h3 class="mb-0">Tugas Kuliah</h3></div></div>
    <div class="app-content"><div class="container-fluid">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Daftar Tugas Kuliah</h3></div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead><tr><th>No.</th><th>Judul Tugas</th><th>Mata Kuliah</th><th>Deskripsi</th><th>Deadline</th><th>File Tugas</th><th>Pengumpulan</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (!$data): ?>
                        <tr><td colspan="8" class="text-center">Belum ada tugas.</td></tr>
                    <?php else: $no=1; foreach ($data as $t): $terlambat = strtotime($t['deadline']) < time(); ?>
                        <tr>
                            <td><?= $no++ ?></td><td><?= h($t['judul_tugas']) ?></td><td><?= h($t['nama_matkul']) ?></td>
                            <td><?= nl2br(h($t['deskripsi'])) ?></td><td><?= h($t['deadline']) ?></td>
                            <td>
                                <?php if (!empty($t['file_tugas'])): ?>
                                    <a href="../assets/tugas/<?= rawurlencode(basename($t['file_tugas'])) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm"><i class="bi bi-download"></i> Download</a>
                                <?php else: ?><span class="text-muted">Tidak ada file</span><?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($t['link_pengumpulan'])): ?>
                                    <a href="<?= h($t['link_pengumpulan']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm"><i class="bi bi-box-arrow-up-right"></i> Kumpulkan</a>
                                <?php else: ?><span class="text-muted">Belum tersedia</span><?php endif; ?>
                            </td>
                            <td>
                                <?php if ($terlambat): ?><span class="badge bg-danger">Deadline Lewat</span>
                                <?php else: ?><span class="badge bg-success">Masih Aktif</span><?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div></div>
</main>
