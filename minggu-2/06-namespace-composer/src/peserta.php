<?php

// Namespace digunakan untuk mengelompokkan class.
namespace App;

class Peserta
{
    public $nama;
    public $jurusan;

    // Constructor untuk mengisi data peserta.
    public function __construct($nama, $jurusan)
    {
        $this->nama = $nama;
        $this->jurusan = $jurusan;
    }

    // Method untuk menampilkan data peserta.
    public function tampilkanData()
    {
        echo "Nama: " . $this->nama . "<br>";
        echo "Jurusan: " . $this->jurusan . "<br>";
    }
}
