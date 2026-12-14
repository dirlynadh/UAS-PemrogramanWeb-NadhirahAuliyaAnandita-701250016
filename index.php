<?php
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
    </div>
</div>

</body>
</html>