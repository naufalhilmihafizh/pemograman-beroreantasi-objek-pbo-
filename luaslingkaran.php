<?php
class luasLingkaran {
    public const phi = 3.14;
    public int $jari; 

    public function __construct(int $isijari = 8) {
        $this->jari = $isijari;
    }

    public function tampil($nama){
        $rumus = luasLingkaran::phi * ($this-> jari * $this->jari);
        echo "Lingkaran {$nama} ini hasilnya adalah: {$rumus}";
    }
    public static function testing() {
        echo "<br/>";
        echo "ini string static"; 
    }

    public function __destruct (){
        echo "program selesai";
    }


}

$lingkaran1 = new luasLingkaran();

$lingkaran1->tampil("roda");
luasLingkaran::testing();