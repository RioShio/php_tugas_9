<?php
class Mobil {
    public $merk;

    function infoMobil() {
        echo "Merk Mobil: " . $this->merk . "<br>";
    }
}

$mobil1 = new Mobil();
$mobil1->merk = "Toyota";

$mobil2 = new Mobil();
$mobil2->merk = "Honda";

$mobil1->infoMobil();
$mobil2->infoMobil();
?>
