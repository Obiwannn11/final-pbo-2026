<?php

//inheritance
require_once 'Asdos.php';

// $asdos = new Asdos("Wawan", 20, "123456789", "Teknik Informatika", "Programming 101");
// echo $asdos->introduce();

$asdos1 = new Asdos();
$asdos1->nim = 1234;
$asdos1->nama = "wawan";

echo $asdos1->nim . "<br>";
echo $asdos1->nama . "<br>";
// echo $asdos1->jurusan . "<br>";
// echo $asdos1->mataKuliah . "<br>";

echo $asdos1->panggilNama();
//  $asdos1->properti();

