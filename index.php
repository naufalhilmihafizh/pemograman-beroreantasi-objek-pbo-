<?php
require_once ('./luaslingkaran.php'); 

use App\Math\luasLingkaran; 
$lingkaran = new luasLingkaran(56);
$lingkaran->tampil('roda'); 
luasLingkaran::testing()
?>