<?php
class Buku {
    public $judul;
    public $pengarang;

    function __construct($judul, $pengarang) {
        $this->judul = $judul;
        $this->pengarang = $pengarang;
    }

    function infoBuku() {
        echo "Judul: " . $this->judul . "<br>";
        echo "Pengarang: " . $this->pengarang;
    }
}

$buku = new Buku("Pemrograman PHP", "Andi");
$buku->infoBuku();
?>
