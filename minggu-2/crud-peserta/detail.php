<?php
// Memeriksa apakah admin sudah login.
require_once __DIR__ . '/auth/auth.php';
// Menghubungkan halaman dengan database.
require_once __DIR__ . '/config/database.php';
// Memanggil class PesertaRepository.
require_once __DIR__ . '/classes/PesertaRepository.php';
// Membuat objek repository menggunakan koneksi PDO.
$pesertaRepository = new PesertaRepository($pdo);

// Mengambil ID peserta dari URL dan memvalidasi nilainya.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Memastikan ID peserta valid.
if (!$id || $id < 1) {
    die('ID peserta tidak valid.');
}
// Mengambil data peserta berdasarkan ID.
$peserta = $pesertaRepository->getById($id);
// Memastikan data peserta ditemukan.
if (!$peserta) {
    die('Data peserta tidak ditemukan.');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <!-- Membuat tampilan menyesuaikan ukuran layar. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Peserta Magang</title>

    <!-- Menghubungkan Bootstrap 5 melalui CDN. -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <!-- Navbar aplikasi. -->
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                Data Peserta Magang
            </a>

            <!-- Menampilkan username admin yang sedang login. -->
            <span class="navbar-text text-white">
                <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>
            </span>
        </div>
    </nav>

    <div class="container py-5">

        <!-- Judul halaman detail peserta. -->
        <div class="mb-4">
            <h2 class="fw-bold">Detail Peserta</h2>
            <p class="text-secondary">
                Informasi lengkap peserta magang.
            </p>
        </div>

        <!-- Card untuk menampilkan informasi peserta. -->
        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="row g-4">

                    <!-- Bagian foto peserta. -->
                    <div class="col-md-4 text-center">

                        <?php if (!empty($peserta['foto'])): ?>

                            <!-- Menampilkan foto jika tersedia. -->
                            <img
                                src="uploads/<?= rawurlencode($peserta['foto']) ?>"
                                alt="Foto <?= htmlspecialchars($peserta['nama']) ?>"
                                class="img-fluid rounded shadow-sm"
                                style="max-width: 220px; max-height: 260px; object-fit: cover;"
                            >

                        <?php else: ?>

                            <!-- Tampilan jika peserta belum memiliki foto. -->
                            <div class="bg-secondary-subtle rounded p-5">
                                <p class="text-secondary mb-0">
                                    Foto belum tersedia
                                </p>
                            </div>

                        <?php endif; ?>

                    </div>

                    <!-- Bagian informasi peserta. -->
                    <div class="col-md-8">

                        <h4 class="fw-bold mb-4">
                            <?= htmlspecialchars($peserta['nama']) ?>
                        </h4>

                        <!-- Menampilkan email peserta. -->
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-semibold">Email</div>
                            <div class="col-sm-8">
                                <?= htmlspecialchars($peserta['email']) ?>
                            </div>
                        </div>

                        <!-- Menampilkan nomor HP peserta. -->
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-semibold">No HP</div>
                            <div class="col-sm-8">
                                <?= htmlspecialchars($peserta['no_hp']) ?>
                            </div>
                        </div>

                        <!-- Menampilkan kampus peserta. -->
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-semibold">Kampus</div>
                            <div class="col-sm-8">
                                <?= htmlspecialchars($peserta['kampus']) ?>
                            </div>
                        </div>

                        <!-- Menampilkan divisi peserta. -->
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-semibold">Divisi</div>
                            <div class="col-sm-8">
                                <?= htmlspecialchars($peserta['nama_divisi']) ?>
                            </div>
                        </div>

                        <!-- Menampilkan status peserta dengan badge Bootstrap. -->
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-semibold">Status</div>
                            <div class="col-sm-8">

                                <?php
                                // Menentukan warna badge berdasarkan status peserta.
                                $warnaStatus = [
                                    'Aktif' => 'success',
                                    'Cuti' => 'warning',
                                    'Selesai' => 'secondary'
                                ];

                                $warna = $warnaStatus[$peserta['status']] ?? 'secondary';
                                ?>

                                <span class="badge bg-<?= $warna ?>">
                                    <?= htmlspecialchars($peserta['status']) ?>
                                </span>

                            </div>
                        </div>

                        <!-- Menampilkan tanggal data peserta dibuat. -->
                        <div class="row mb-4">
                            <div class="col-sm-4 fw-semibold">Tanggal Dibuat</div>
                            <div class="col-sm-8">
                                <?= htmlspecialchars($peserta['created_at']) ?>
                            </div>
                        </div>

                        <!-- Tombol navigasi kembali dan edit peserta. -->
                        <div class="d-flex gap-2 flex-wrap">

                            <a href="index.php" class="btn btn-secondary">
                                Kembali
                            </a>

                            <a
                                href="edit.php?id=<?= (int) $peserta['id'] ?>"
                                class="btn btn-primary"
                            >
                                Edit Peserta
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Memuat JavaScript Bootstrap 5. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
