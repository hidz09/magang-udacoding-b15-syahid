<?php

// Class adalah cetakan untuk membuat object.
class identitas
{
    // Property untuk menyimpan data peserta.
    public $nama;
    public $jurusan;
    public $divisi;

    // Constructor mengisi data saat object dibuat.
    public function __construct($nama, $jurusan, $divisi)
    {
        $this->nama = $nama;
        $this->jurusan = $jurusan;
        $this->divisi = $divisi;
    }

    // Method untuk menampilkan data peserta.
    public function tampilkanData()
    {
        echo "Nama: " . $this->nama . "<br>";
        echo "Jurusan: " . $this->jurusan . "<br>";
        echo "Divisi: " . $this->divisi . "<br>";
    }

    // Method untuk menampilkan aktivitas peserta.
    public function belajar()
    {
        echo $this->nama . " sedang belajar " . $this->divisi . ".<br>";
    }
}

// Membuat object dari class Peserta.
$peserta1 = new identitas("Zikri", "PPLG", "Web Development");

// Memanggil method object.
$peserta1->tampilkanData();
$peserta1->belajar();

?>
