<?php
// NIM: 251130289 - Nama: Ardian Husaeni
// 03 - Encapsulation & Constant
class Mahasiswa {
    private $nama;
    const JURUSAN = "Informatika";
    public function setNama($nama) { $this->nama = $nama; }
    public function getNama() { return $this->nama; }
}
$mhs = new Mahasiswa();
$mhs->setNama("Ardi");
echo "Nama: " . $mhs->getNama() . PHP_EOL;
echo "Jurusan: " . Mahasiswa::JURUSAN . PHP_EOL;
?>
