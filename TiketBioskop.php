<?php

class TiketBioskop {
    // Property private (Encapsulation)
    private $namaPemesan;
    private $judulFilm;
    private $jenisStudio;
    private $hariTayang;
    private $jamTayang;
    private $metodeBayar;
    private $kursiInput = [];
    private $daftarKursi = [];
    private $jumlahTiket = 0;
    private $hargaDasar = 0;
    private $biayaLayanan = 0;
    private $diskon = 0;
    private $totalBayar = 0;
    private $pesanError = [];

    // Method 1: Constructor
    public function __construct($namaPemesan, $judulFilm, $jenisStudio, $hariTayang, $jamTayang, $kursiDipilih, $metodeBayar) {
        $this->namaPemesan = htmlspecialchars(trim($namaPemesan));
        $this->judulFilm   = $judulFilm;
        $this->jenisStudio = $jenisStudio;
        $this->hariTayang  = $hariTayang;
        $this->jamTayang   = $jamTayang;
        $this->metodeBayar = $metodeBayar;

        // Ubah string kursi (misal: "F4, F5") menjadi array
        if (!empty(trim($kursiDipilih))) {
            $this->kursiInput = array_map('trim', explode(',', $kursiDipilih));
        }
        $this->jumlahTiket = count($this->kursiInput);
    }

    // Method 2: Validasi Input (Logika 1 - IF)
    public function validasiInput() {
        if (empty($this->namaPemesan)) {
            $this->pesanError[] = "Nama pemesan tidak boleh kosong.";
        }
        if ($this->jumlahTiket < 1) {
            $this->pesanError[] = "Silakan pilih minimal 1 kursi pada denah studio.";
        }
        if ($this->jumlahTiket > 8) {
            $this->pesanError[] = "Maksimal pemesanan adalah 8 kursi dalam satu transaksi.";
        }
        return empty($this->pesanError);
    }

    // Method 3: Penentuan Harga Studio (Logika 2 - SWITCH-CASE)
    private function tentukanHargaStudio() {
        switch ($this->jenisStudio) {
            case 'Reguler':  $this->hargaDasar = 40000; break;
            case 'Premiere': $this->hargaDasar = 75000; break;
            case 'IMAX':     $this->hargaDasar = 100000; break;
            default:         $this->hargaDasar = 40000; break;
        }
    }

    // Method 4: Perulangan FOR untuk memproses daftar nomor kursi terpilih
    private function prosesDaftarKursi() {
        $this->daftarKursi = [];
        for ($i = 0; $i < $this->jumlahTiket; $i++) {
            $this->daftarKursi[] = htmlspecialchars($this->kursiInput[$i]);
        }
    }

    // Method 5: Perhitungan Total, Biaya Layanan & Diskon (Logika 3 - IF-ELSEIF-ELSE)
    public function prosesTransaksi() {
        if (!$this->validasiInput()) {
            return false;
        }

        $this->tentukanHargaStudio();
        $hargaSatuan = $this->hargaDasar;

        // Penyesuaian tarif weekend vs diskon pembelian >= 4 tiket
        if ($this->hariTayang == 'Sabtu' || $this->hariTayang == 'Minggu') {
            $hargaSatuan += 10000;
            $subtotal = $hargaSatuan * $this->jumlahTiket;
            $this->diskon = 0;
        } elseif ($this->jumlahTiket >= 4) {
            $subtotal = $hargaSatuan * $this->jumlahTiket;
            $this->diskon = 0.10 * $subtotal;
        } else {
            $subtotal = $hargaSatuan * $this->jumlahTiket;
            $this->diskon = 0;
        }

        $this->hargaDasar   = $hargaSatuan;
        $this->biayaLayanan = 4000 * $this->jumlahTiket;
        $this->totalBayar   = ($subtotal + $this->biayaLayanan) - $this->diskon;
        $this->prosesDaftarKursi();

        return true;
    }

    // Method 6: Getter Detail Tiket
    public function getDetailTiket() {
        return [
            'kode'         => 'XXI-' . rand(10000, 99999),
            'nama'         => $this->namaPemesan,
            'film'         => $this->judulFilm,
            'studio'       => $this->jenisStudio,
            'hari'         => $this->hariTayang,
            'jam'          => $this->jamTayang,
            'jumlah'       => $this->jumlahTiket,
            'kursi'        => implode(', ', $this->daftarKursi),
            'kursi_array'  => $this->daftarKursi,
            'harga_satuan' => $this->hargaDasar,
            'layanan'      => $this->biayaLayanan,
            'diskon'       => $this->diskon,
            'metode'       => $this->metodeBayar,
            'total'        => $this->totalBayar
        ];
    }

    // Method 7: Getter Error
    public function getErrors() {
        return $this->pesanError;
    }
}
?>