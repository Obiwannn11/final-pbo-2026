<?php

class Orang {
    public $nama;
    public $umur;
    private $marga  = "Andi";

    // public function __construct($nama, $umur, $marga) {
    //     $this->nama = $nama;
    //     $this->umur = $umur;
    //     $this->marga = $marga;
    // }

    protected function panggilNama() {
        return "Nama saya adalah " . $this->nama;
    }

    public function getUmur() {
        return "Umur saya adalah " . $this->umur;
    }

    public function namaMarga() {
        return "Marga saya adalah " . $this->marga;
    }
}