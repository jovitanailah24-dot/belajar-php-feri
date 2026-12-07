<?php

class smartphone{
    public $merk ;
    public $baterai = 100;
    public $kapasitasram;

    public function __construct($merk, $baterai = 100, $kapasitasram){
        $this -> merk = $merk;
        $this -> baterai = $baterai;
        $this -> kapasitasram = $kapasitasram;
    }
    public function isibaterai () {
        echo $this ->merk . "jumlah baterai" . $this ->baterai."<br>";
}
}

// object 1
$hpasep=new smartphone ("iphone 18 promax", 100, "1 tb");

//memanggil method
$hpasep-> isibaterai ();

?>
