<?php
session_start();
require_once 'TiketBioskop.php';

if (!isset($_SESSION['riwayat_tiket'])) {
    $_SESSION['riwayat_tiket'] = [];
}

$errors = [];
$sukses = false;

if (isset($_POST['reset'])) {
    $_SESSION['riwayat_tiket'] = [];
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pesan'])) {
    $tiket = new TiketBioskop(
        $_POST['nama'] ?? '',
        $_POST['film'] ?? '',
        $_POST['studio'] ?? '',
        $_POST['hari'] ?? '',
        $_POST['jumlah'] ?? 0
    );

    if ($tiket->prosesTransaksi()) {
        $_SESSION['riwayat_tiket'][] = $tiket->getDetailTiket();
        $sukses = true;
    } else {
        $errors = $tiket->getErrors();
    }
}

$daftarFilm = ["Avengers: Secret Wars", "Interstellar", "Agak Laen 2", "Dune: Messiah"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Tiket Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">🎬 Cinema XXI - Pemesanan Tiket</span>
    </div>
</nav>

<div class="container">
    <div class="row">
        <!-- Kolom Kiri: Form Input -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Form Pemesanan Tiket</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $err): ?>
                                <div><?= $err; ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($sukses): ?>
                        <div class="alert alert-success">Tiket berhasil dipesan!</div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Nama Pemesan</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Judul Film</label>
                            <select name="film" class="form-select">
                                <?php foreach ($daftarFilm as $film): ?>
                                    <option value="<?= $film; ?>"><?= $film; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Studio</label>
                            <select name="studio" class="form-select">
                                <option value="Reguler">Reguler (Rp 40.000)</option>
                                <option value="Premiere">Premiere (Rp 75.000)</option>
                                <option value="IMAX">IMAX (Rp 100.000)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hari Tayang</label>
                            <select name="hari" class="form-select">
                                <option value="Senin">Senin (Weekday)</option>
                                <option value="Selasa">Selasa (Weekday)</option>
                                <option value="Rabu">Rabu (Weekday)</option>
                                <option value="Kamis">Kamis (Weekday)</option>
                                <option value="Jumat">Jumat (Weekday)</option>
                                <option value="Sabtu">Sabtu (Weekend +10rb/tiket)</option>
                                <option value="Minggu">Minggu (Weekend +10rb/tiket)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Tiket</label>
                            <input type="number" name="jumlah" class="form-control" min="1" max="10" value="1" required>
                        </div>
                        <button type="submit" name="pesan" class="btn btn-primary w-100">Pesan Tiket</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Tabel Output -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Tiket Terpesan</h5>
                    <?php if (!empty($_SESSION['riwayat_tiket'])): ?>
                        <form method="POST" class="mb-0">
                            <button type="submit" name="reset" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if (empty($_SESSION['riwayat_tiket'])): ?>
                        <p class="text-muted text-center my-3">Belum ada tiket yang dipesan.</p>
                    <?php else: ?>
                        <table class="table table-bordered table-striped">
                            <thead class="table-secondary">
                                <tr>
                                    <th>No</th>
                                    <th>Pemesan</th>
                                    <th>Film & Studio</th>
                                    <th>Hari & Kursi</th>
                                    <th>Total Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($_SESSION['riwayat_tiket'] as $item): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $item['nama']; ?></td>
                                        <td><?= $item['film']; ?> (<?= $item['studio']; ?>)</td>
                                        <td><?= $item['hari']; ?> - Kursi: <?= $item['kursi']; ?></td>
                                        <td>
                                            Rp <?= number_format($item['total'], 0, ',', '.'); ?>
                                            <?php if ($item['diskon'] > 0): ?>
                                                <br><small class="text-success">Diskon Rp <?= number_format($item['diskon'], 0, ',', '.'); ?></small>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>