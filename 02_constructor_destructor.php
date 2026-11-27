<?php
// NIM: 251130289 - Nama: Ardian Husaeni
// 02 - Constructor & Destructor
class Mahasiswa {
    public $nama;
    public function __construct($nama) {
        $this->nama = $nama;
        echo "Object Mahasiswa $this->nama dibuat." . PHP_EOL;
    }
    public function __destruct() {
        echo "Object Mahasiswa $this->nama dihapus." . PHP_EOL;
    }
}
$mhs = new Mahasiswa("Ardi");
?>
