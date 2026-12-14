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
}
?>