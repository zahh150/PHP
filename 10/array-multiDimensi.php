<?php
// Contoh array multidimensi
$mahasiswa = [
    [
        "nama" => "Hagya Mutiara Assidiqi",
        "nim" => "230101001",
        "jurusan" => "Informatika"
    ],
    [
        "nama" => "Azizah Nur Rohmah",
        "nim" => "230101002",
        "jurusan" => "Sistem Informasi"
    ],
    [
        "nama" => "Riana Nur'aeni",
        "nim" => "230101003",
        "jurusan" => "Teknik Komputer"
    ]
];

// Menampilkan data
foreach ($mahasiswa as $data) {
    echo "Nama: " . $data["nama"] . "<br>";
    echo "NIM: " . $data["nim"] . "<br>";
    echo "Jurusan: " . $data["jurusan"] . "<br><hr>";
}
?>
