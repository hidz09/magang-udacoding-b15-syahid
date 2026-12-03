
<?php

class Kelas
{
    // PUBLIC: bisa diakses langsung dari luar class.
    public $nama;

    // PROTECTED: bisa diakses dari class ini dan turunannya.
    protected $jurusan;

    // PRIVATE: hanya bisa diakses dari dalam class ini.
    private $nilai;

    // Constructor untuk mengisi data awal.
    public function __construct($nama, $jurusan, $nilai)
    {
        $this->nama = $nama;
        $this->jurusan = $jurusan;
        $this->nilai = $nilai;
    }

    // Getter untuk mengambil nilai private.
    public function getNilai()
    {
        return $this->nilai;
    }

    // Setter untuk mengubah nilai private.
    public function setNilai($nilai)
    {
        // Memastikan nilai berada di antara 0 sampai 100.
        if ($nilai >= 0 && $nilai <= 100) {
            $this->nilai = $nilai;
        } else {
            echo "Nilai harus antara 0 sampai 100.<br>";
        }
    }

    // Getter untuk mengambil nilai protected.
    public function getJurusan()
    {
        return $this->jurusan;
    }

    // Method untuk menampilkan seluruh data.
    public function tampilkanData()
    {
        echo "Nama: " . $this->nama . "<br>";
        echo "Jurusan: " . $this->jurusan . "<br>";
        echo "Nilai: " . $this->nilai . "<br>";
    }
}

// Membuat object dari class Peserta.
$peserta1 = new Kelas("Zikri", "PPLG", 85);

// Mengakses property public secara langsung.
echo "Nama: " . $peserta1->nama . "<br>";

// Mengakses property protected melalui getter.
echo "Jurusan: " . $peserta1->getJurusan() . "<br>";

// Mengakses property private melalui getter.
echo "Nilai awal: " . $peserta1->getNilai() . "<br>";

// Mengubah nilai menggunakan setter.
$peserta1->setNilai(95);

echo "Nilai setelah diubah: " . $peserta1->getNilai() . "<br>";

echo "<br>";

// Menampilkan seluruh data.
$peserta1->tampilkanData();

?>
