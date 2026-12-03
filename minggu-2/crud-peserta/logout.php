<?php

// Memulai session agar data login bisa diakses.
session_start();

// Mengosongkan seluruh data yang tersimpan di session.
$_SESSION = [];

// Mengakhiri session admin.
session_destroy();

// Mengarahkan admin kembali ke halaman login.
header('Location: login.php');

// Menghentikan proses setelah logout.
exit;