<?php 

class Rekening {
    public $pemilik;
    private $saldo;
      
    public function __construct($pemilik, $saldo) {
        $this->pemilik = $pemilik;
        $this->saldo = $saldo;
    }
       
    public function lihatSaldo() {
        return "Saldo milik " . $this->pemilik . " adalah Rp " . $this->saldo;
    }
}

$rek1 = new Rekening("Ibnu", 100000);
echo $rek1->lihatSaldo();
echo "<br>";
echo $rek1->pemilik;

?>
