<?php

// Pengaturan koneksi database.
$host = 'localhost';
$dbname = 'db_magang';
$username = 'root';
$password = '';

try {
    // Membuat koneksi menggunakan PDO.
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Mengatur PDO agar menampilkan error ketika query gagal.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Mengatur hasil query agar berbentuk array asosiatif.
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
