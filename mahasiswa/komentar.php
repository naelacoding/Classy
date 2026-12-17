<?php
// Mengambil ID user yang sedang login
$id_user = (int)($_SESSION['id_user'] ?? 0);

// Mengambil ID jadwal dan ID komentar dari URL
$id_komentar_tujuan = (int)($_GET['id_komentar'] ?? 0);
$id_jadwal = (int)($_GET['id'] ?? $_POST['id_jadwal'] ?? 0);

// Mengambil ID notifikasi
$id_notifikasi = (int)($_GET['notifikasi'] ?? 0);

// Jika halaman dibuka dari notifikasi balasan,
// cari jadwal berdasarkan komentar yang dibalas
if ($id_komentar_tujuan > 0) {
    $cari_komentar = $db->sql("
        SELECT id_jadwal
        FROM komentar
        WHERE id_komentar = $id_komentar_tujuan
        LIMIT 1
    ");

    if ($cari_komentar) {
        $id_jadwal = (int)$cari_komentar[0]['id_jadwal'];
    }
}

$error = '';
$pesan_sukses = '';

// Mengubah status notifikasi menjadi sudah dibaca
if ($id_notifikasi > 0 && $id_user > 0) {
    $db->sql("
        UPDATE notifikasi
        SET status = 'dibaca'
        WHERE id_notifikasi = $id_notifikasi
          AND id_user = $id_user
          AND jenis = 'komentar'
    ");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isi = trim($_POST['isi_komentar'] ?? '');
    if ($id_jadwal <= 0 || $isi === '') {
        $error = 'Komentar tidak boleh kosong.';
    } else {
        $cek = $db->sql("SELECT id_jadwal FROM jadwal WHERE id_jadwal = $id_jadwal");
        if (!$cek) {
            $error = 'Jadwal tidak ditemukan.';
        } else {
            $ok = $db->insert('komentar', [
                'id_jadwal' => $id_jadwal,
                'id_user' => $id_user,
                'isi_komentar' => $isi
            ]);
            if ($ok) {
                $pesan_sukses = 'Komentar berhasil dikirim.';
            } else {
                $error = 'Komentar gagal dikirim.';
            }
        }
    }
}


$jadwal = $db->sql("
    SELECT
        j.id_jadwal,
        j.judul,
        j.tanggal,

        (SELECT m.nama_matkul
         FROM matkul m
         WHERE m.id_matkul = j.id_matkul
        ) AS nama_matkul

    FROM jadwal j
    ORDER BY j.tanggal DESC
");

if (!is_array($jadwal)) {
    $jadwal = [];
}

if (!is_array($jadwal)) $jadwal = [];

$detail = null;
if ($id_jadwal > 0) {
    
$hasil = $db->sql("
    SELECT j.*,

        (SELECT m.nama_matkul
         FROM matkul m
         WHERE m.id_matkul = j.id_matkul
        ) AS nama_matkul

    FROM jadwal j
    WHERE j.id_jadwal = $id_jadwal
");

    $detail = $hasil[0] ?? null;
}

$komentar = [];
if ($detail) {
    
$komentar = $db->sql("
    SELECT k.*,

        (SELECT u.user
         FROM users u
         WHERE u.id_user = k.id_user
        ) AS user

    FROM komentar k
    WHERE k.id_jadwal = $id_jadwal
    ORDER BY k.created_at DESC
");

if (!is_array($komentar)) {
    $komentar = [];
}

    if (!is_array($komentar)) $komentar = [];
}
?>
<main class="app-main">
    <div class="app-content-header"><div class="container-fluid"><h3 class="mb-0">Komentar Mahasiswa</h3></div></div>
    <div class="app-content"><div class="container-fluid">
        <?php if ($pesan_sukses): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= h($pesan_sukses) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

        <div class="card">

                <div class="card-header">

                    <h3 class="card-title">
                        <i class="bi bi-calendar-week"></i>
                        Pilih Jadwal Kuliah
                    </h3>

                </div>

                <div class="card-body">

                    <form method="get" action="./">

                        <input type="hidden"
                               name="page"
                               value="komentar">

                        <div class="mb-3">

                            <label class="form-label">
                                Pilih Mata Kuliah
                            </label>

                            <select name="id"
                                    class="form-select"
                                    onchange="this.form.submit()"
                                    required>

                                <option value="">
                                    -- Pilih Mata Kuliah --
                                </option>

                                <?php foreach ($jadwal as $j): ?>

                                    <option
                                        value="<?= (int)$j['id_jadwal'] ?>"
                                        <?= $id_jadwal == $j['id_jadwal'] ? 'selected' : '' ?>>

                                        <?= h($j['nama_matkul'] ?? 'Mata Kuliah tidak ditemukan') ?>
                                        -
                                        <?= h($j['judul']) ?>
                                        (<?= h($j['tanggal']) ?>)

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </form>

                    <?php if (empty($jadwal)): ?>

                        <p class="text-muted mb-0">
                            Belum ada jadwal kuliah yang tersedia.
                        </p>

                    <?php endif; ?>

                </div>

            </div>



        <?php if ($detail): ?>
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="bi bi-chat-square-text"></i> Komentar Jadwal</h3></div>
                <div class="card-body">
                    <h5><?= h($detail['judul']) ?></h5>
                    <p>
                        Mata Kuliah: <?= h($detail['nama_matkul']) ?><br>
                        Tanggal: <?= h($detail['tanggal']) ?><br>
                        Ruangan: <?= h($detail['ruangan']) ?>
                    </p>
                    <hr>
                    <form method="post" action="./?page=komentar&id=<?= $id_jadwal ?>">
                        <input type="hidden" name="id_jadwal" value="<?= $id_jadwal ?>">
                        <div class="mb-3">
                            <label class="form-label">Tulis Komentar</label>
                            <textarea name="isi_komentar" class="form-control" rows="3" placeholder="Tulis komentar kamu di sini..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Kirim Komentar</button>
                    </form>
                    <hr>
                    <h5><i class="bi bi-chat-dots"></i> Daftar Komentar</h5>
                    <?php if (!$komentar): ?>
                        <p class="text-muted">Belum ada komentar pada jadwal ini.</p>
                    <?php else: foreach ($komentar as $k): ?>
                        <div class="border rounded p-3 mb-3">
                            <strong><i class="bi bi-person-circle"></i> <?= h($k['user'] ?? 'Pengguna') ?></strong>
                            <p class="mb-1 mt-2"><?= nl2br(h($k['isi_komentar'])) ?></p>
                            <small class="text-muted"><?= h($k['created_at']) ?></small>
                            <?php
                            $id_k = (int)$k['id_komentar'];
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

                            if (!is_array($balasan)) $balasan = [];
                            ?>
                            <?php foreach ($balasan as $b): ?>
                                <div class="mt-3 ms-3 p-3 border-start border-3 rounded">
                                    <strong class="text-primary"><i class="bi bi-shield-check"></i> <?= h($b['nama_admin'] ?? 'Admin') ?></strong>
                                    <p class="mb-1 mt-2"><?= nl2br(h($b['isi_balasan'])) ?></p>
                                    <small class="text-muted"><?= h($b['created_at']) ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div></div>
</main>
