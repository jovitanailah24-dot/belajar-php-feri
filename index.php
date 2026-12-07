
<?php
class smartphone {
    public $merk;
    public $baterai = 100;
    public $kapasitasRAM;

    public function bukaaplikasi($namaApp) {
        return "Membuka aplikasi " . $namaApp;
    }

    public function isibaterai($jumlah) {
        $this->baterai = $jumlah;
        return "Baterai berhasil diisi menjadi " . $this->baterai . "%";
    }

    public function ambilfoto($jenisFoto) {
        return "Mengambil foto " . $jenisFoto;
    }
}

$hpasep = new smartphone();

$hpasep->merk = "iPhone 18 Pro Max";
$hpasep->baterai = 100;
$hpasep->kapasitasRAM = "1TB";

echo $hpasep->bukaaplikasi("kamera") . "<br>";
echo $hpasep->isibaterai(100) . "<br>";
echo $hpasep->ambilfoto("selfie") . "<br>";
?>
