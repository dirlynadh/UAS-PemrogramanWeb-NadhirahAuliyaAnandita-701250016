<?php

class TiketBioskop {
    // Property private (Encapsulation)
    private $namaPemesan;
    private $judulFilm;
    private $jenisStudio;
    private $hariTayang;
    private $jumlahTiket;
    private $hargaDasar = 0;
    private $diskon = 0;
    private $totalBayar = 0;
    private $daftarKursi = [];
    private $pesanError = [];

    // Method 1: Constructor
    public function __construct($namaPemesan, $judulFilm, $jenisStudio, $hariTayang, $jumlahTiket) {
        $this->namaPemesan = htmlspecialchars(trim($namaPemesan));
        $this->judulFilm   = $judulFilm;
        $this->jenisStudio = $jenisStudio;
        $this->hariTayang  = $hariTayang;
        $this->jumlahTiket = (int) $jumlahTiket;
    }

    // Method 2: Getter untuk mengambil hasil
    public function getDetailTiket() {
        return [
            'nama'   => $this->namaPemesan,
            'film'   => $this->judulFilm,
            'studio' => $this->jenisStudio,
            'hari'   => $this->hariTayang,
            'jumlah' => $this->jumlahTiket,
            'kursi'  => implode(', ', $this->daftarKursi),
            'diskon' => $this->diskon,
            'total'  => $this->totalBayar
        ];
    }

    // Method 3: Validasi Input (Logika 1 - IF)
    public function validasiInput() {
        if (empty($this->namaPemesan)) {
            $this->pesanError[] = "Nama pemesan tidak boleh kosong.";
        }
        if ($this->jumlahTiket < 1 || $this->jumlahTiket > 10) {
            $this->pesanError[] = "Jumlah tiket harus antara 1 sampai 10 tiket.";
        }
        return empty($this->pesanError);
    }

    // Method 4: Harga Studio (Logika 2 - SWITCH-CASE)
    private function tentukanHargaStudio() {
        switch ($this->jenisStudio) {
            case 'Reguler':  $this->hargaDasar = 40000; break;
            case 'Premiere': $this->hargaDasar = 75000; break;
            case 'IMAX':     $this->hargaDasar = 100000; break;
            default:         $this->hargaDasar = 40000; break;
        }
    }

    // Method 5: Perulangan FOR untuk cetak nomor kursi
    private function generateNomorKursi() {
        $this->daftarKursi = [];
        for ($i = 1; $i <= $this->jumlahTiket; $i++) {
            $this->daftarKursi[] = "A-" . $i;
        }
    }

    // Method 6: Proses Utama & Diskon (Logika 3 - IF-ELSEIF-ELSE)
    public function prosesTransaksi() {
        if (!$this->validasiInput()) {
            return false;
        }

        $this->tentukanHargaStudio();
        $subtotal = $this->hargaDasar * $this->jumlahTiket;

        if ($this->hariTayang == 'Sabtu' || $this->hariTayang == 'Minggu') {
            $subtotal += (10000 * $this->jumlahTiket);
            $this->diskon = 0;
        } elseif ($this->jumlahTiket >= 4) {
            $this->diskon = 0.10 * $subtotal;
        } else {
            $this->diskon = 0;
        }

        $this->totalBayar = $subtotal - $this->diskon;
        $this->generateNomorKursi();
        return true;
    }

    // Method 7: Getter Error
    public function getErrors() {
        return $this->pesanError;
    }
}
?>