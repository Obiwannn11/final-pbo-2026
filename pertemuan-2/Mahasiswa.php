<?php

class Mahasiswa {
    public $nama1 ="wawab";
    public $nim1;
    public $jurusan1;
    public $asap;

    public function __construct($nama, $nim, $jurusan) {

        $this->nama1 = $nama;
        $this->nim1 = $nim; 
        $this->jurusan1 = $jurusan;

        echo "Nama: " . $this->nama1 . "<br>";
        echo "NIM: " . $this->nim1 . "<br>";
        echo "Jurusan: " . $this->jurusan1 . "<br>";

        $this->tampilkanInfo();
    }

        public function tampilkanInfo() {
            return "Nama: " . $this->nama1 . ", NIM: " . $this->nim1 . ", Jurusan: " . $this->jurusan1;
        }
}

$mahasiswa1 = new Mahasiswa("John Doe", "123456789", "Teknik Informatika");

$mahasiswa1->nama1 = "Jane Smith";
$mahasiswa1->nim1 = "987654321";
$mahasiswa1->jurusan1 = "Sistem Informasi";

echo $mahasiswa1->tampilkanInfo();
