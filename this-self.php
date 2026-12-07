<?php

class smartphone {
    public $merk;
    public $baterai;
    public $kapasitasram;

    public static $jumlah_smartphone = 0;

    public function __construct($merk, $baterai = 100, $kapasitasram = "1tb") {
        $this->merk = $merk;
        $this->baterai = $baterai;
        $this->kapasitasram = $kapasitasram;

        self::$jumlah_smartphone++;
    }

    public function __destruct() {
        echo "Objek smartphone <b>{$this->merk}</b> telah dihapus dari memori komputer<br>";
    }

    public function isibaterai() {
        echo $this->merk . " jumlah baterai: " . $this->baterai . "%<br>";
    }

    public static function getjumlahsmartphone() {
        return self::$jumlah_smartphone;
    }
}

// Membuat objek
$hpAsep = new smartphone("iphone 18 promax", 100, "1tb");
$hpFeri = new smartphone("samsung", 100, "1tb");
$hpHasan = new smartphone("oppo", 100, "1tb");
$hpRafa = new smartphone("redmi", 100, "1tb");

// Memanggil method
$hpAsep->isibaterai();
$hpFeri->isibaterai();
$hpHasan->isibaterai();
$hpRafa->isibaterai();

echo "<hr>";

// Menampilkan jumlah smartphone
echo "Total smartphone yang berhasil dibuat: " .
     smartphone::getjumlahsmartphone() . " buah.<br>";

// Menghapus satu objek
unset($hpAsep);

?>
