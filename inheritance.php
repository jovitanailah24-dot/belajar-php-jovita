<?php

class smartphone {
    public $merk;
    protected $baterai;
    public $kapasitasRAM;
    public static $jumlah_smartphone = 0;
    public function __construct($merk, $baterai = 100, $kapasitasRAM) {

        $this -> merk = $merk;
        $this -> baterai = $baterai;
        $this -> kapasitasRAM = $kapasitasRAM;
    
        self::$jumlah_smartphone++;

        echo "smartphone {$this -> merk} berhasil dibuat. <br>";
    }

    public function __destruct () {

    echo "objek smartphone {$this -> merk} telah dihapus . <br>";
    }

    public function isibaterai () {

    echo $this->merk."jumlah baterai".$this->baterai."<br>";
    }

    public function tampilkanData () {

    echo "merk:". $this -> merk . "<br>";
    echo "baterai = 100" . $this -> baterai = 100 . "<br>";
    echo "kapasitasRAM" . $this -> kapasitasRAM . "<br>";
    }
    
    public static function getJumlahSmartphone() {

    return
    self:: $jumlah_smartphone;
        }
    }

    class hpAsep extends smartphone {
        public function tampilkanInfohpAsep () {

        echo "<b> informasi hpAsep </b> <br>";
        echo "merk :" . $this -> merk . "<br>";
        echo "baterai = 100 :" . $this -> baterai = 100 . "<br>";
        echo "kapasitasRAM : " . $this -> kapasitasRAM . "<br>";
        $this->isibaterai();
        }
    }

    $hpAsep = new hpAsep ("iphone 18 promax", "100", "1 tb");
    $hpFeri = new smartphone ("samsung", "100", "1 tb");
    $hpHasan = new smartphone ("oppo", "100", "1 tb");
    $hpRafa = new smartphone ("redmi", "100","1 tb");

    echo "<hr>";

    $hpAsep -> tampilkanInfohpAsep();

    echo "<hr>";

    $hpFeri->isibaterai();
    $hpHasan->isibaterai();
    $hpRafa->isibaterai();

    echo "<hr>";

    echo "merk hpAsep :" . $hpAsep ->merk . "<br>";
    
    echo "<hr>";

    echo "total smartphone yang berhasil dibuat " .smartphone :: getJumlahSmartphone (). "buah<br>";

    echo "<hr>";

    unset ($hpAsep);

    if (isset ($hpAsep)) {

    echo "objek masih ada di memori <br>";

    }else{

    echo "objek hpAsep sudah tidak ada di memori <br>";
    }

    ?>

    

