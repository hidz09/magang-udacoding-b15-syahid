<?php
// CLASS INDUK
// Class Peserta menjadi cetakan utama yang diwariskan ke class lain.
class Peserta
{
    public $nama;
    public $asal;

    // Constructor untuk mengisi data peserta.
    public function __construct($nama, $asal)
    {
        $this->nama = $nama;
        $this->asal = $asal;
    }

    // Method yang bisa digunakan oleh semua class turunan.
    public function perkenalan()
    {
        echo "Nama: " . $this->nama . "<br>";
        echo "Asal: " . $this->asal . "<br>";
    }

    // Method yang nantinya akan diubah oleh class turunan.
    public function tampilkanDivisi()
    {
        echo "Divisi: Peserta Umum<br>";
    }
}


// CLASS TURUNAN 1
// extends digunakan agar PesertaWeb mewarisi class Peserta.
class PesertaWeb extends Peserta
{
    // Method overriding: mengganti implementasi method induk.
    public function tampilkanDivisi()
    {
        echo "Divisi: Web Development<br>";
    }
}


// CLASS TURUNAN 2
class PesertaUIUX extends Peserta
{
    // Mengubah method tampilkanDivisi dari class induk.
    public function tampilkanDivisi()
    {
        echo "Divisi: UI/UX Design<br>";
    }
}


// CLASS TURUNAN 3
class PesertaAI extends Peserta
{
    // Mengubah method tampilkanDivisi dari class induk.
    public function tampilkanDivisi()
    {
        echo "Divisi: Artificial Intelligence<br>";
    }
}


// MEMBUAT OBJECT PESERTA WEB
$web = new PesertaWeb("Zikri", "Harau");

echo "=== PESERTA WEB ===<br>";
$web->perkenalan();
$web->tampilkanDivisi();

echo "<br>";


// MEMBUAT OBJECT PESERTA UI/UX
$uiux = new PesertaUIUX("Andi", "Payakumbuh");

echo "=== PESERTA UI/UX ===<br>";
$uiux->perkenalan();
$uiux->tampilkanDivisi();

echo "<br>";


// MEMBUAT OBJECT PESERTA AI
$ai = new PesertaAI("Budi", "Bukittinggi");

echo "=== PESERTA AI ===<br>";
$ai->perkenalan();
$ai->tampilkanDivisi();

?>
