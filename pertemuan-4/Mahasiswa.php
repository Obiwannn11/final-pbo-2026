<?php

require_once 'Orang.php';

class Mahasiswa extends Orang {

    public $nim;
    public $jurusan;
    public $mataKuliah;


    // public function __construct($nama, $umur, $marga, $nim, $jurusan, $mataKuliah) {
    //     parent::__construct($nama, $umur, $marga);
    //     $this->nim = $nim;
    //     $this->jurusan = $jurusan;
    //     $this->mataKuliah = $mataKuliah;
    // }

    public function properti(){
        echo 
        "Nama: " . $this->nama .  " <br> " . 
        "NIM: " . $this->nim  .  " <br> " . 
        "umur: " . $this->umur  .  " <br> " . 
        // "marga: " . $this->marga  .  " <br> " . 
        "jurusan: " . $this->jurusan  .  " <br> " . 
        "mataKuliah: " . $this->mataKuliah  .  " <br> ";
    }

    public function panggilNama()
    {
        // Override method panggilNama() dari kelas Orang + keluarkan dengan NIM
        return parent::panggilNama() . " dengan NIM " . $this->nim;
    }
}


// private
// protected
// public