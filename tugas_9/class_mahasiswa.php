<?php
class Mahasiswa {
    public $nama;

    function tampilkanNama() {
        echo "Nama Mahasiswa: " . $this->nama;
    }
}

$mhs = new Mahasiswa();
$mhs->nama = "Rio";
$mhs->tampilkanNama();
?>
