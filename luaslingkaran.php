<?php
class luasLingkaran {
    public const phi = 3.14;
    public int $jari; 

    public function tampil($nama){
        $rumus = luasLingkaran::phi * ($this-> jari * $this->jari);
        echo "Lingkaran {$nama} ini hasilnya adalah: {$rumus}";
    }
    public static function testing() {
        echo "<br/>";
        echo "ini string static"; 
    }

}

$lingkaran1 = new luasLingkaran();
$lingkaran1->jari = 50;

$lingkaran1->tampil("roda depan");
luasLingkaran::testing();