<?php

include 'Mahasiswa.php';

class Asdos extends Mahasiswa {
    public $mataKuliahAsdos;

    private $sksKuliah;

    // public function __construct($nama, $umur, $marga, $nim, $jurusan, $mataKuliah, $mataKuliahAsdos) {
    //     parent::__construct($nama, $umur, $marga, $nim, $jurusan, $mataKuliah);
    //     $this->mataKuliahAsdos = $mataKuliahAsdos;
    // }

    public function introduce() {
        return parent::introduce() . " Saya juga menjadi asisten dosen untuk mata kuliah " . $this->mataKuliahAsdos . ".";
    }
}