
<?php

// Abstract class adalah class dasar yang tidak bisa dibuat object langsung.
abstract class Peserta
{
    public $nama;

    public function __construct($nama)
    {
        $this->nama = $nama;
    }

    // Method biasa yang bisa digunakan class anak.
    public function perkenalan()
    {
        echo "Nama peserta: " . $this->nama . "<br>";
    }

    // Abstract method wajib dibuat ulang oleh class anak.
    abstract public function tampilkanDivisi();
}

// Interface berisi aturan method yang harus dibuat oleh class.
interface Sertifikat
{
    public function terbitkanSertifikat();
}

// Class PesertaWeb mewarisi Peserta dan menerapkan Sertifikat.
class PesertaWeb extends Peserta implements Sertifikat
{
    public function tampilkanDivisi()
    {
        echo "Divisi: Web Development<br>";
    }

    public function terbitkanSertifikat()
    {
        echo "Sertifikat Web Development diterbitkan.<br>";
    }
}

// Class PesertaUIUX.
class PesertaUIUX extends Peserta implements Sertifikat
{
    public function tampilkanDivisi()
    {
        echo "Divisi: UI/UX Design<br>";
    }

    public function terbitkanSertifikat()
    {
        echo "Sertifikat UI/UX Design diterbitkan.<br>";
    }
}

// Membuat object dari class anak.
$peserta1 = new PesertaWeb("Zikri");
$peserta2 = new PesertaUIUX("Andi");

// Menampilkan data peserta Web.
$peserta1->perkenalan();
$peserta1->tampilkanDivisi();
$peserta1->terbitkanSertifikat();

echo "<br>";

// Menampilkan data peserta UI/UX.
$peserta2->perkenalan();
$peserta2->tampilkanDivisi();
$peserta2->terbitkanSertifikat();

?>
