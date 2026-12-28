<?php

class Mobil {

    public $merk;
    public $warna;

    public function infoMobil() {
        return "Mobil ini adalah " . $this->merek . " (" . $this->warna . ")";
    }
}

$mobil1 = new Mobil();
$mobil1->merek = "monster";
$mobil1->warna = "merah";

echo $mobil1->infoMobil();

?>
