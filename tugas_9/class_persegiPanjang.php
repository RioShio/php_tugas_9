<?php
class PersegiPanjang {
    public $panjang;
    public $lebar;

    function hitungLuas() {
        return $this->panjang * $this->lebar;
    }
}

$pp = new PersegiPanjang();
$pp->panjang = 10;
$pp->lebar = 5;

echo "Luas Persegi Panjang: " . $pp->hitungLuas();
?>
