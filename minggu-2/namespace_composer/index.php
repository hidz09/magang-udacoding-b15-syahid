 <?php

// Memanggil autoload dari Composer.
require_once __DIR__ . '/vendor/autoload.php';

// Menggunakan class Peserta dari namespace App.
use App\Peserta;

// Membuat object Peserta.
$peserta1 = new Peserta("Zikri", "PPLG");

// Menampilkan data peserta.
$peserta1->tampilkanData();

?>