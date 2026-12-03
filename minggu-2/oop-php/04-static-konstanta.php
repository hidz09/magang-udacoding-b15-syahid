
<?php

class Pengguna
{
    // Konstanta memiliki nilai tetap.
    const NAMA_PROGRAM = "Pelatihan Web Development";

    // Static property dimiliki oleh class, bukan object.
    public static $jumlahPengguna= 0;

    public $nama;
    public $jurusan;

    public function __construct($nama, $jurusan)
    {
        $this->nama = $nama;
        $this->jurusan = $jurusan;

        // Menambah jumlah peserta setiap object dibuat.
        self::$jumlahPengguna++;
    }

    public function tampilkanData()
    {
        echo "Nama: " . $this->nama . "<br>";
        echo "Jurusan: " . $this->jurusan . "<br>";
    }

    // Static method bisa dipanggil langsung dari class.
    public static function tampilkanJumlah()
    {
        echo "Jumlah peserta: " . self::$jumlahPengguna. "<br>";
    }
}

// Menampilkan konstanta dari class.
echo "Program: " . Pengguna::NAMA_PROGRAM . "<br><br>";

// Membuat beberapa object.
$peserta1 = new Pengguna("Zikri", "PPLG");
$peserta2 = new Pengguna("Andi", "TKJ");
$peserta3 = new Pengguna("Budi", "DKV");

// Menampilkan data peserta.
$peserta1->tampilkanData();
echo "<br>";

$peserta2->tampilkanData();
echo "<br>";

$peserta3->tampilkanData();
echo "<br>";

// Memanggil static method tanpa membuat object baru.
Pengguna::tampilkanJumlah();

?>
