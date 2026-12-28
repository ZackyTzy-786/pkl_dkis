<?php 

class Mobil {
      public $merk;
      public $warna;

      public function __construction($merk, $warna) {
      $this->nama = $nama;
      $this->warna = $warna;
      }
      
      public function infoMobil() {
        return "Mobil ini adalah " . $this->merk . " (" . $this->warna . ")";
      }
}

$mobil1 = new Mobil("Supra", "Hitam");
echo $mobil1->infoMobil();

?>