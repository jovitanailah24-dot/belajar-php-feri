
<?php

// CLASS INDUK (PARENT CLASS)

class smartphone {

    // PUBLIC: Bisa diakses dari mana saja
    public $merk;

    // PROTECTED: Bisa diakses class induk dan turunannya
    protected $baterai;

    // PRIVATE: Hanya bisa diakses dalam class smartphone
    private $kapasitasRAM;

    // Properti statis
    public static $jumlah_smartphone = 0;

    // CONSTRUCTOR
    public function __construct($merk, $baterai, $kapasitasRAM) {

        $this->merk = $merk;
        $this->baterai = $baterai;
        $this->kapasitasRAM = $kapasitasRAM;

        self::$jumlah_smartphone++;

        echo "Smartphone {$this->merk} telah dibuat.<br>";
    }

    // DESTRUCTOR
    public function __destruct() {

        echo "Objek smartphone {$this->merk} telah dihapus.<br>";
    }

    // METHOD PUBLIC
    public function isibaterai() {

        echo $this->merk . " jumlah baterai " . $this->baterai . "%<br>";
    }

    // METHOD UNTUK MENAMPILKAN DATA
    public function tampilkanData() {

        echo "Merk: " . $this->merk . "<br>";
        echo "Baterai: " . $this->baterai . "%<br>";
        echo "Kapasitas RAM: " . $this->kapasitasRAM . "<br>";
    }

    // METHOD STATIC
    public static function getJumlahsmartphone() {

        return self::$jumlah_smartphone;
    }
}


// CLASS TURUNAN (CHILD CLASS)

class hpasep extends smartphone {

    public function tampilkaninfohpasep() {

        echo "<b>Informasi HP Asep</b><br>";

        // PUBLIC
        echo "Merk: " . $this->merk . "<br>";

        // PROTECTED
        echo "Baterai: " . $this->baterai . "%<br>";

        // PRIVATE tidak bisa diakses langsung dari child class

        $this->isibaterai();
    }
}


// MEMBUAT OBJEK

$hpasep = new hpasep("iphone18promax", "100", "1tb");

$hpferi = new smartphone("samsung", "100", "1tb");
$hphasan = new smartphone("oppo", "100", "1tb");
$hprafa = new smartphone("redmi", "100", "1tb");

echo "<hr>";

// MEMANGGIL METHOD CLASS TURUNAN

$hpasep->tampilkaninfohpasep();

echo "<hr>";

// MEMANGGIL METHOD CLASS INDUK

$hpferi->isibaterai();
$hphasan->isibaterai();
$hprafa->isibaterai();

echo "<hr>";

// MENGAKSES PROPERTY PUBLIC

echo "Merk HP Asep: " . $hpasep->merk . "<br>";

echo "<hr>";

// MENGAKSES PROPERTY STATIC

echo "Total smartphone yang berhasil dibuat: "
    . smartphone::getJumlahsmartphone() . " buah.<br>";

echo "<hr>";

// MENGHAPUS OBJEK

unset($hpasep);

if (isset($hpasep)) {

    echo "Objek masih ada di memori.<br>";

} else {

    echo "Objek hpasep sudah tidak ada di memori.<br>";
}

?>
