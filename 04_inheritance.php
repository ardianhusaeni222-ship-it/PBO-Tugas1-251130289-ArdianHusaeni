<?php
// NIM: 251130289 - Nama: Ardian Husaeni
// 04 - Inheritance
class Mahasiswa {
    public $nama;
    public function perkenalan() {
        return "Saya $this->nama";
    }
}
class MahasiswaAktif extends Mahasiswa {
    public function status() {
        return $this->perkenalan() . " - Mahasiswa Aktif";
    }
}
$mhs = new MahasiswaAktif();
$mhs->nama = "Ardi";
echo $mhs->status() . PHP_EOL;
?>
