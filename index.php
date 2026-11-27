<?php
class Mahasiswa {
    public $nama;
    public $nim;
    public $jurusan;

    public function __construct($nama, $nim, $jurusan) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
    }

    public function tampilkanData() {
        return "Nama: $this->nama | NIM: $this->nim | Jurusan: $this->jurusan";
    }
}

$mhs1 = new Mahasiswa("Ardian Husaeni", "222", "Informatika");
echo $mhs1->tampilkanData();
?>
