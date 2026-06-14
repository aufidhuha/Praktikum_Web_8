<?php

function volume($luas, $tinggi){
    $volume = $luas * $tinggi;
    echo "Volume adalah : $volume cm";
}

function luas_persegi($p, $l, $t){
    $luas = $p * $l;
    echo "Luas persegi adalah : $luas cm <br>"; volume($luas, $t);
}

$panjang = 20;
$lebar = 10;
$tinggi = 5;

echo "panjang persegi : $panjang cm<br>";
echo "lebar persegi : $lebar cm<br>";
echo "lebar persegi : $lebar cm<br><br>"; luas_persegi($panjang, $lebar, $tinggi);