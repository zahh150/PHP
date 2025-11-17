<?php
$umur = 18;
$nilai = 80;

if ($umur >= 17) {
    if ($nilai >= 75) {
        echo "Kamu lulus SNBP!";
    } else {
        echo "Kamu cukup umur, tapi belum lulus SNBP.";
    }
} else {
    echo "Kamu belum cukup umur untuk daftar SNBP.";
}
?>
