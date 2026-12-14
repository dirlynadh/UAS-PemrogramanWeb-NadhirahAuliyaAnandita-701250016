<?php
session_start();
require_once 'TiketBioskop.php';

if (!isset($_SESSION['riwayat_tiket'])) {
    $_SESSION['riwayat_tiket'] = [];
}

$errors = [];
$tiketTerbaru = null;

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
        $_POST['jam'] ?? '',
        $_POST['kursi_dipilih'] ?? '',
        $_POST['metode'] ?? 'DANA'
    );

    if ($tiket->prosesTransaksi()) {
        $detail = $tiket->getDetailTiket();
        $_SESSION['riwayat_tiket'][] = $detail;
        $tiketTerbaru = $detail;
    } else {
        $errors = $tiket->getErrors();
    }
}

// Kumpulkan kursi yang sudah terpesan di session agar otomatis abu-abu (Tidak Tersedia)
$kursiTerisi = ['A3', 'A4', 'B5', 'B6', 'C7', 'C8', 'D1', 'D2'];
foreach ($_SESSION['riwayat_tiket'] as $item) {
    if (!empty($item['kursi_array'])) {
        $kursiTerisi = array_merge($kursiTerisi, $item['kursi_array']);
    }
}

$daftarFilm = [
    "3726 MDPL",
    "Avengers: Doomsday",
    "Dune: Part Three",
    "Jumanji 3",
    "Komang",
    "Perayaan Mati Rasa",
    "Sore: Istri dari Masa Depan",
    "Bila Esok Ibu Tiada",
    "Pabrik Gula",
    "Agak Laen 2",
    "Jumbo"
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRANSMART JAMBI XXI - Pemesanan Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-xxi {
            background-color: #0b1c36;
            border-bottom: 3px solid #d4af37;
        }
        .brand-gold {
            color: #d4af37;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .card-modern {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(11, 28, 54, 0.07);
        }
        /* Denah Kursi ala TIX ID / XXI */
        .legend-box {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            display: inline-block;
            vertical-align: middle;
        }
        .seat-grid {
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: center;
        }
        .seat-row {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .aisle {
            width: 24px;
        }
        .seat {
            width: 34px;
            height: 32px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.15s ease;
            background-color: #0f294a;
            color: #ffffff;
        }
        .seat:hover:not(.occupied) {
            transform: scale(1.08);
            background-color: #1d4ed8;
        }
        .seat.selected {
            background-color: #0d6efd;
            color: #fff;
            box-shadow: 0 0 0 2px #93c5fd;
        }
        .seat.occupied {
            background-color: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
        }
        .screen-curve {
            width: 85%;
            height: 14px;
            margin: 22px auto 6px;
            border-bottom: 4px solid #64748b;
            border-radius: 50%;
        }
        .btn-xxi {
            background-color: #0b1c36;
            color: #facc15;
            font-weight: 700;
            letter-spacing: 0.5px;
            border: none;
            padding: 12px;
            border-radius: 10px;
        }
        .btn-xxi:hover {
            background-color: #15315b;
            color: #fde047;
        }
        .badge-presale {
            background-color: #d4af37;
            color: #0b1c36;
            font-weight: 700;
            font-size: 11px;
        }
        .ticket-divider {
            border-top: 2px dashed #cbd5e1;
            margin: 14px 0;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-xxi mb-4 py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <span class="navbar-brand mb-0 h4"><span class="brand-gold">XXI</span> TRANSMART JAMBI XXI</span>
            <small class="text-light d-block opacity-75">Sistem Pemesanan Tiket Bioskop Online</small>
        </div>
        <span class="badge bg-warning text-dark px-3 py-2">Desember 2026</span>
    </div>
</nav>

<div class="container pb-5">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger rounded-3 shadow-sm">
            <strong>Perhatian:</strong>
            <ul class="mb-0 mt-1">
                <?php foreach ($errors as $err): ?>
                    <li><?= $err; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="" id="formBooking">
        <div class="row g-4">
            <!-- KOLOM KIRI: Pilih Film, Jadwal & Denah Kursi -->
            <div class="col-lg-7">
                <div class="card card-modern p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-dark">1. Detail Penonton & Jadwal Tayang</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Nama Pemesan</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Judul Film</label>
                            <select name="film" class="form-select">
                                <?php foreach ($daftarFilm as $film): ?>
                                    <option value="<?= $film; ?>"><?= $film; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Jenis Studio</label>
                            <select name="studio" id="pilihStudio" class="form-select" onchange="hitungEstimasi()">
                                <option value="Reguler" data-harga="40000">Reguler (Rp 40.000)</option>
                                <option value="Premiere" data-harga="75000">Premiere (Rp 75.000)</option>
                                <option value="IMAX" data-harga="100000">IMAX (Rp 100.000)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Hari Tayang</label>
                            <select name="hari" id="pilihHari" class="form-select" onchange="hitungEstimasi()">
                                <option value="Senin">Senin (Weekday)</option>
                                <option value="Selasa">Selasa (Weekday)</option>
                                <option value="Rabu">Rabu (Weekday)</option>
                                <option value="Kamis">Kamis (Weekday)</option>
                                <option value="Jumat">Jumat (Weekday)</option>
                                <option value="Sabtu">Sabtu (Weekend +10rb)</option>
                                <option value="Minggu">Minggu (Weekend +10rb)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Jam Tayang</label>
                            <select name="jam" class="form-select">
                                <option value="12:30">12:30 WIB</option>
                                <option value="15:00">15:00 WIB</option>
                                <option value="18:45">18:45 WIB</option>
                                <option value="21:15">21:15 WIB</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Denah Pilih Kursi -->
                <div class="card card-modern p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0 text-dark">2. Pilih Tempat Duduk</h5>
                        <span class="badge bg-light text-secondary border">Anak usia 2+ tahun wajib tiket</span>
                    </div>

                    <!-- Legenda Warna Kursi -->
                    <div class="d-flex justify-content-center gap-4 my-3 py-2 bg-light rounded-3 small">
                        <div><span class="legend-box me-1" style="background:#0f294a;"></span> Tersedia</div>
                        <div><span class="legend-box me-1" style="background:#e5e7eb;"></span> Tidak Tersedia</div>
                        <div><span class="legend-box me-1" style="background:#0d6efd;"></span> Pilihanmu</div>
                    </div>

                    <!-- Grid Kursi Baris A - F -->
                    <div class="seat-grid my-2">
                        <?php
                        $baris = ['A', 'B', 'C', 'D', 'E', 'F'];
                        foreach ($baris as $b):
                        ?>
                            <div class="seat-row">
                                <?php for ($k = 1; $k <= 8; $k++):
                                    $kodeKursi = $b . $k;
                                    $isOccupied = in_array($kodeKursi, $kursiTerisi);
                                ?>
                                    <?php if ($k == 5): ?>
                                        <div class="aisle"></div>
                                    <?php endif; ?>
                                    <button type="button"
                                            class="seat <?= $isOccupied ? 'occupied' : ''; ?>"
                                            data-seat="<?= $kodeKursi; ?>"
                                            <?= $isOccupied ? 'disabled' : 'onclick="toggleKursi(this)"'; ?>>
                                        <?= $kodeKursi; ?>
                                    </button>
                                <?php endfor; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Lengkungan Layar Bioskop -->
                    <div class="screen-curve"></div>
                    <p class="text-center text-muted small fw-semibold tracking-wide mb-0">LAYAR BIOSKOP</p>

                    <input type="hidden" name="kursi_dipilih" id="inputKursi" value="">
                </div>
            </div>

            <!-- KOLOM KANAN: Ringkasan Order & Metode Pembayaran -->
            <div class="col-lg-5">
                <div class="card card-modern p-4 mb-4">
                    <h5 class="fw-bold mb-3">3. Ringkasan Order & Pembayaran</h5>

                    <div class="bg-light p-3 rounded-3 mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">TEMPAT DUDUK</span>
                            <span class="fw-bold text-primary" id="labelKursi">Kursi belum dipilih</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">HARGA TIKET</span>
                            <span class="fw-semibold" id="labelHargaTiket">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">BIAYA LAYANAN (Rp 4.000/tiket)</span>
                            <span class="fw-semibold" id="labelLayanan">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between text-success" id="rowDiskon" style="display:none !important;">
                            <span class="small fw-semibold">DISKON PROMO (10% min. 4 tiket)</span>
                            <span class="fw-bold" id="labelDiskon">- Rp 0</span>
                        </div>
                        <div class="ticket-divider"></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark">TOTAL BAYAR</span>
                            <span class="fs-4 fw-bold text-dark" id="labelTotal">Rp 0</span>
                        </div>
                    </div>

                    <!-- Pilihan Metode Pembayaran -->
                    <label class="form-label fw-semibold small mb-2">Metode Pembayaran</label>
                    <div class="list-group mb-3">
                        <label class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <div>
                                <input class="form-check-input me-2" type="radio" name="metode" value="DANA" checked>
                                <strong>DANA</strong>
                                <span class="badge bg-warning text-dark ms-1" style="font-size:10px;">Instan</span>
                            </div>
                            <small class="text-muted">E-Wallet</small>
                        </label>
                        <label class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <div>
                                <input class="form-check-input me-2" type="radio" name="metode" value="blu by BCA Digital">
                                <strong>blu by BCA Digital</strong>
                            </div>
                            <small class="text-muted">Virtual Account</small>
                        </label>
                        <label class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <div>
                                <input class="form-check-input me-2" type="radio" name="metode" value="ShopeePay / QRIS">
                                <strong>ShopeePay / QRIS</strong>
                            </div>
                            <small class="text-muted">Scan QR</small>
                        </label>
                    </div>

                    <button type="submit" name="pesan" class="btn btn-xxi w-100">
                        SELESAIKAN PEMBAYARAN ANDA
                    </button>
                </div>

                <!-- E-Ticket / Bukti Order Terbaru -->
                <?php if ($tiketTerbaru): ?>
                    <div class="card card-modern border-start border-4 border-success p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge badge-presale mb-1">XXI E-TICKET • LUNAS</span>
                                <h5 class="fw-bold mb-0"><?= $tiketTerbaru['film']; ?></h5>
                                <small class="text-muted">TRANSMART JAMBI XXI • STUDIO <?= strtoupper($tiketTerbaru['studio']); ?></small>
                            </div>
                            <span class="badge bg-dark"><?= $tiketTerbaru['kode']; ?></span>
                        </div>
                        <div class="ticket-divider"></div>
                        <div class="row small g-2">
                            <div class="col-6">
                                <span class="text-muted d-block">Pemesan</span>
                                <strong><?= $tiketTerbaru['nama']; ?></strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Jadwal</span>
                                <strong><?= $tiketTerbaru['hari']; ?>, <?= $tiketTerbaru['jam']; ?> WIB</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Kursi (<?= $tiketTerbaru['jumlah']; ?> Tiket)</span>
                                <strong class="text-primary"><?= $tiketTerbaru['kursi']; ?></strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Metode & Total</span>
                                <strong><?= $tiketTerbaru['metode']; ?> • Rp <?= number_format($tiketTerbaru['total'], 0, ',', '.'); ?></strong>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <!-- Riwayat Transaksi Terpesan -->
    <div class="card card-modern p-4 mt-2">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Riwayat Tiket Terpesan</h5>
            <?php if (!empty($_SESSION['riwayat_tiket'])): ?>
                <form method="POST" class="mb-0">
                    <button type="submit" name="reset" class="btn btn-sm btn-outline-danger">Reset Riwayat</button>
                </form>
            <?php endif; ?>
        </div>

        <?php if (empty($_SESSION['riwayat_tiket'])): ?>
            <p class="text-muted text-center my-3 mb-0">Belum ada tiket yang dipesan. Silakan pilih kursi pada denah di atas.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Pemesan</th>
                            <th>Film & Studio</th>
                            <th>Jadwal & Kursi</th>
                            <th>Metode</th>
                            <th>Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['riwayat_tiket'] as $item): ?>
                            <tr>
                                <td><span class="badge bg-secondary"><?= $item['kode']; ?></span></td>
                                <td class="fw-semibold"><?= $item['nama']; ?></td>
                                <td><?= $item['film']; ?> <span class="badge bg-info text-dark"><?= $item['studio']; ?></span></td>
                                <td><?= $item['hari']; ?> (<?= $item['jam']; ?>) — <strong><?= $item['kursi']; ?></strong></td>
                                <td><?= $item['metode']; ?></td>
                                <td class="fw-bold text-dark">
                                    Rp <?= number_format($item['total'], 0, ',', '.'); ?>
                                    <?php if ($item['diskon'] > 0): ?>
                                        <small class="d-block text-success">Hemat Rp <?= number_format($item['diskon'], 0, ',', '.'); ?></small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    let kursiTerpilih = [];

    function toggleKursi(btn) {
        const kode = btn.getAttribute('data-seat');
        const index = kursiTerpilih.indexOf(kode);

        if (index === -1) {
            if (kursiTerpilih.length >= 8) {
                alert('Maksimal pemilihan 8 kursi per transaksi.');
                return;
            }
            kursiTerpilih.push(kode);
            btn.classList.add('selected');
        } else {
            kursiTerpilih.splice(index, 1);
            btn.classList.remove('selected');
        }

        kursiTerpilih.sort();
        document.getElementById('inputKursi').value = kursiTerpilih.join(', ');
        hitungEstimasi();
    }

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungEstimasi() {
        const selectStudio = document.getElementById('pilihStudio');
        const hargaDasar = parseInt(selectStudio.options[selectStudio.selectedIndex].getAttribute('data-harga'));
        const hari = document.getElementById('pilihHari').value;
        const jumlah = kursiTerpilih.length;

        let hargaSatuan = hargaDasar;
        if (hari === 'Sabtu' || hari === 'Minggu') {
            hargaSatuan += 10000;
        }

        const subtotal = hargaSatuan * jumlah;
        const layanan = 4000 * jumlah;
        let diskon = 0;

        if (hari !== 'Sabtu' && hari !== 'Minggu' && jumlah >= 4) {
            diskon = 0.10 * subtotal;
        }

        const total = (subtotal + layanan) - diskon;

        document.getElementById('labelKursi').innerText = jumlah > 0 ? kursiTerpilih.join(', ') : 'Kursi belum dipilih';
        document.getElementById('labelHargaTiket').innerText = jumlah > 0 ? `${formatRupiah(hargaSatuan)} x ${jumlah}` : 'Rp 0';
        document.getElementById('labelLayanan').innerText = formatRupiah(layanan);
        document.getElementById('labelTotal').innerText = formatRupiah(total);

        const rowDiskon = document.getElementById('rowDiskon');
        if (diskon > 0) {
            rowDiskon.style.setProperty('display', 'flex', 'important');
            document.getElementById('labelDiskon').innerText = '- ' + formatRupiah(diskon);
        } else {
            rowDiskon.style.setProperty('display', 'none', 'important');
        }
    }
</script>

</body>
</html>