<?php
// NIM: 251130289 - Nama: Ardian Husaeni
// 01 - Class & Object
class Mahasiswa {
    public $nama;
    public $jurusan;
    public function perkenalan() {
        return "Halo, saya $this->nama dari jurusan $this->jurusan.";
    }
}
$mhs1 = new Mahasiswa();
$mhs1->nama = "Ardi";
$mhs1->jurusan = "Informatika";
echo $mhs1->perkenalan() . PHP_EOL;
$mhs2 = new Mahasiswa();
$mhs2->nama = "Budi";
$mhs2->jurusan = "Sistem Informasi";
echo $mhs2->perkenalan() . PHP_EOL;
?>
