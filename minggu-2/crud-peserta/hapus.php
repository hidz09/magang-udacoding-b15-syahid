<?php
// Memeriksa apakah admin sudah login sebelum halaman ditampilkan.
require_once __DIR__ . '/auth/auth.php';
require_once __DIR__ . '/config/csrf.php';
// Memanggil koneksi database PDO.
require_once __DIR__ . '/config/database.php';
// Memanggil class PesertaRepository.
require_once __DIR__ . '/classes/PesertaRepository.php';

$pesertaRepository = new PesertaRepository($pdo);

// Memastikan permintaan menggunakan POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Metode permintaan tidak diizinkan.');
}

csrfValidateRequest();

// Mengambil ID peserta.
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die('ID peserta tidak valid.');
}

// Mengambil data peserta sebelum dihapus.
$peserta = $pesertaRepository->getById($id);

if (!$peserta) {
    die('Data peserta tidak ditemukan.');
}

// Menghapus data peserta.
if ($pesertaRepository->delete($id)) {

    // Menghapus file foto jika tersedia.
    if (!empty($peserta['foto'])) {
        $lokasiFoto = __DIR__ . '/uploads/' . $peserta['foto'];

        if (is_file($lokasiFoto)) {
            unlink($lokasiFoto);
        }
    }

    header('Location: index.php?deleted=1');
    exit;
}

die('Data peserta gagal dihapus.');

?>
