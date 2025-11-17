<?php
define("NAMA_SITUS", "kodingers");
define("VERSI", 1.0);
define("PENULIS", "Azizah Nur Rohmah");

echo "Selamat datang di " . NAMA_SITUS . "<br>";
echo "Versi: " . VERSI . "<br>";
echo "Dibuat oleh: " . PENULIS;

function infoSitus() {
    echo "<br>Ini adalah situs " . NAMA_SITUS;
}

infoSitus();
?>
