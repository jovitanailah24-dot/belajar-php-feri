
<?php

class smartphone {
    public $merk;
    public $baterai = 100;
    public $kapasitasram;

    public static $jumlah_smartphone = 0;

    public function __construct($merk, $kapasitasram, $baterai = 100) {
        $this->merk = $merk;
        $this->baterai = $baterai;
        $this->kapasitasram = $kapasitasram;

        self::$jumlah_smartphone++;
    }

    public function __destruct() {
        echo "Objek smartphone <b>{$this->merk}</b> telah dihapus dari memori komputer.<br>";
    }

    public function isibaterai() {
        echo $this->merk . " jumlah baterai: " . $this->baterai . "%<br>";
    }

    public static function getjumlahsmartphone() {
        return self::$jumlah_smartphone;
    }
}

// Membuat objek
$hpAsep = new smartphone("iphone 18 promax", "1tb", 100);
$hpFeri = new smartphone("samsung", "1tb", 100);
$hpHasan = new smartphone("oppo", "1tb", 100);
$hpRafa = new smartphone("redmi", "1tb", 100);

// Memanggil method
$hpAsep->isibaterai();
$hpFeri->isibaterai();
$hpHasan->isibaterai();
$hpRafa->isibaterai();

echo "<hr>";

// Menampilkan jumlah smartphone
echo "Total smartphone yang berhasil dibuat: "
    . smartphone::getjumlahsmartphone() . " buah.<br>";

// Menghapus salah satu objek
unset($hpAsep);

?>
