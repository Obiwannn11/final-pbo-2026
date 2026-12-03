<?php

// require 'config.php';
include 'Mahasiswa.php';

$mhs1 = new Mahasiswa("John Doe", "123456", "Informatika");

// $mhs1->setNama("Jane Smith");
// $mhs1->setNim("654321");
// $mhs1->setJurusan("Sistem Informasi");

// echo "Nama: " . $mhs1->nama . "<br>";
// echo "nim: " . $mhs1->getNim() . "<br>";

$mhs1->nama = "Alif";
echo "<br>Nama: $mhs1->nama <br>";
// $mhs1->nim = "1234567890";

require 'jurusan1.php';

require 'nim.php';



// echo "NIM: " . $mhs1->getNim() . "<br>";
// echo "Jurusan: " . $mhs1->getJurusan() . "<br>";


