<?php

// membuat array dasar
$buah = array("Alpukat", "Mangga", "Pisang");

// menampilkan array
echo $buah[2]. "<br>";
echo $buah[0]. "<br>";
echo $buah[1]. "<br>";

// menghapus isi array
unset($buah[2]);  //menghapus pisang

// menambahkan isi pada array
$buah[3] = "Apel";  //menambahkan isi pada indeks ke 3
$buah[] = "Pear";  //menambahkan isi pada indeks terakhir

// mencetak array dengan perulangan
echo "<hr>";
foreach($buah as $buahan){
    echo $buahan. "<br>";
}
?>
