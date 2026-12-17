<main class="app-main">
        
     <?php
$jadwal = $db->sql("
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

if (!is_array($jadwal)) $jadwal = [];

$tugas = $db->sql("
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

if (!is_array($tugas)) $tugas = [];

$id_user = (int)($_SESSION['id_user'] ?? 0);
$hasilKomentar = $db->sql("SELECT COUNT(*) AS total FROM komentar WHERE id_user = $id_user");
$totalKomentar = $hasilKomentar[0]['total'] ?? 0;
?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Selamat Datang, <?= h($nama) ?></h3>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4 col-12">
                    <div class="small-box text-bg-primary">
                        <div class="inner"><h3><?= count($jadwal) ?></h3><p>Jadwal Kuliah Mendatang</p></div>
                        <div class="small-box-icon"><i class="bi bi-calendar-week"></i></div>
                        <a href="./?page=jadwal" class="small-box-footer">Lihat Jadwal <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="small-box text-bg-success">
                        <div class="inner"><h3><?= count($tugas) ?></h3><p>Tugas Belum Deadline</p></div>
                        <div class="small-box-icon"><i class="bi bi-journal-text"></i></div>
                        <a href="./?page=tugas" class="small-box-footer">Lihat Tugas <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="small-box text-bg-warning">
                        <div class="inner"><h3><?= (int)$totalKomentar ?></h3><p>Komentar Saya</p></div>
                        <div class="small-box-icon"><i class="bi bi-chat-dots"></i></div>
                        <a href="./?page=komentar" class="small-box-footer">Lihat Komentar <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="bi bi-calendar-event"></i> Jadwal Kuliah Terdekat</h3></div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead><tr><th>No.</th><th>Judul</th><th>Mata Kuliah</th><th>Tanggal</th><th>Jam</th><th>Ruangan</th></tr></thead>
                        <tbody>
                        <?php if (!$jadwal): ?>
                            <tr><td colspan="6" class="text-center">Belum ada jadwal kuliah.</td></tr>
                        <?php else: $no=1; foreach ($jadwal as $j): ?>
                            <tr>
                                <td><?= $no++ ?></td><td><?= h($j['judul']) ?></td>
                                <td><?= h($j['nama_matkul']) ?></td><td><?= h($j['tanggal']) ?></td>
                                <td><?= h($j['jam_mulai']) ?> - <?= h($j['jam_selesai']) ?></td>
                                <td><?= h($j['ruangan']) ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="bi bi-journal-text"></i> Tugas Terbaru</h3></div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead><tr><th>Judul Tugas</th><th>Mata Kuliah</th><th>Deadline</th></tr></thead>
                        <tbody>
                        <?php if (!$tugas): ?>
                            <tr><td colspan="3" class="text-center">Belum ada tugas.</td></tr>
                        <?php else: foreach (array_slice($tugas, 0, 5) as $t): ?>
                            <tr><td><?= h($t['judul_tugas']) ?></td><td><?= h($t['nama_matkul']) ?></td><td><?= h($t['deadline']) ?></td></tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
               