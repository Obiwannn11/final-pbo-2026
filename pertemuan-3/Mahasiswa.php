<?php

class Mahasiswa {
    public $nama;
    public $nim;
    public $jurusan;
    static $jumlahMahasiswa = 0;

    public function __construct($nama, $nim, $jurusan) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
        self::$jumlahMahasiswa++;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getNim() {
        return $this->nim;
    }

    public function getJurusan() {
        return $this->jurusan;
    }

    public function setNama($nama) {
        if (strlen($nama) > 10) {   
            echo "Nama tidak boleh lebih dari 10 karakter.";
            return;
        }
        $this->nama = $nama;
    }

    public function setNim($nilai) {
        if (strlen($nilai) != 10) {
            echo "NIM harus terdiri dari 10 karakter.";
            return;
        }
        $this->nim = $nilai;
    }

    public function setJurusan($jurusan) {
        $this->jurusan = $jurusan;
    }
}