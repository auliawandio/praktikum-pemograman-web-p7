<?php
$jumlahUang = 1575250;

// Variabel untuk menyimpan sisa uang setelah pembagian
$sisa = $jumlahUang;

// Pecahan Rp. 100.000 ($a)
$a = (int)($sisa / 100000);
$sisa = $sisa % 100000;

// Pecahan Rp. 50.000 ($b)
$b = (int)($sisa / 50000);
$sisa = $sisa % 50000;

// Pecahan Rp. 20.000 ($c)
$c = (int)($sisa / 20000);
$sisa = $sisa % 20000;

// Pecahan Rp. 5.000 ($d)
$d = (int)($sisa / 5000);
$sisa = $sisa % 5000;

// Pecahan Rp. 100 ($e)
$e = (int)($sisa / 100);
$sisa = $sisa % 100;

// Pecahan Rp. 50 ($f)
$f = (int)($sisa / 50);
$sisa = $sisa % 50;

echo "Jumlah Rp. 100.000 : ".$a."<br />";
echo "Jumlah Rp. 50.000 : ".$b."<br />";
echo "Jumlah Rp. 20.000 : ".$c."<br />";
echo "Jumlah Rp. 5.000 : ".$d."<br />";
echo "Jumlah Rp. 100 : ".$e."<br />";
echo "Jumlah Rp. 50 : ".$f."<br />";
?>