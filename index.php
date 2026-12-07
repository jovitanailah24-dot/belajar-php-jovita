<?php
class smartphone{
public $merk;
public $baterai=100;
public $kapasitasRAM;

public function bukaaplikasi ($namaApp) {
    return $namaApp;
}
public function isibaterai ($jumlahbaterai) {
    return $jumlahbaterai;;
}
public function ambilfoto ($potret) {
    return $potret;
}
}
$hpasep=new smartphone();
$hpasep->merk="iphone 18 promax";
$hpasep->baterai=100;
$hpasep->kapasitasRAM="1TB";

echo$hpasep->bukaaplikasi("kamera");
echo$hpasep->isibaterai(100);
echo$hpasep->ambilfoto("selfie");
?>