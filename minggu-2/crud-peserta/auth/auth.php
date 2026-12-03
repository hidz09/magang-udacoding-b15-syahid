<?php

// Memeriksa apakah session sudah aktif.
// Jika belum, PHP akan memulai session.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa apakah ID admin tersimpan di dalam session.
// Tanda ! berarti kondisi dibalik, yaitu jika ID admin tidak tersedia.
if (!isset($_SESSION['admin_id'])) {

    // Mengarahkan pengguna yang belum login ke halaman login.
    header('Location: login.php');

    // Menghentikan proses agar halaman CRUD tidak bisa dibuka.
    exit;
}