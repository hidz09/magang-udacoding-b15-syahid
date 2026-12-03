<?php
// Memeriksa apakah admin sudah login sebelum halaman ditampilkan.
require_once __DIR__ . '/auth/auth.php';
require_once __DIR__ . '/config/csrf.php';
// Memanggil koneksi database PDO.
require_once __DIR__ . '/config/database.php';
// Memanggil class PesertaRepository.
require_once __DIR__ . '/classes/PesertaRepository.php';

$pesertaRepository = new PesertaRepository($pdo);
$dataDivisi = $pesertaRepository->getDivisi();

// Mengambil ID peserta dari URL.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die('ID peserta tidak valid.');
}

// Mengambil data peserta berdasarkan ID.
$peserta = $pesertaRepository->getById($id);

if (!$peserta) {
    die('Data peserta tidak ditemukan.');
}

$errors = [];
$daftarStatus = ['Aktif', 'Cuti', 'Selesai'];

// Memproses form ketika dikirim.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfValidateRequest();

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $noHp = trim($_POST['no_hp'] ?? '');
    $kampus = trim($_POST['kampus'] ?? '');
    $divisiId = (int) ($_POST['divisi_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    // Validasi input wajib.
    if ($nama === '' || $email === '' || $noHp === '' || $kampus === '') {
        $errors[] = 'Semua data wajib diisi.';
    }

    // Validasi email.
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    // Memeriksa email milik peserta lain.
    if (
        $email !== '' &&
        filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $stmt = $pdo->prepare(
            "SELECT id FROM peserta WHERE email = :email AND id != :id LIMIT 1"
        );

        $stmt->execute([
            'email' => $email,
            'id' => $id
        ]);

        if ($stmt->fetch()) {
            $errors[] = 'Email sudah digunakan peserta lain.';
        }
    }

    // Validasi divisi.
    $daftarIdDivisi = array_map(
        'intval',
        array_column($dataDivisi, 'id')
    );

    if (!in_array($divisiId, $daftarIdDivisi, true)) {
        $errors[] = 'Divisi tidak valid.';
    }

    // Validasi status.
    if (!in_array($status, $daftarStatus, true)) {
        $errors[] = 'Status tidak valid.';
    }

    // Menyiapkan foto lama sebagai nilai awal.
    $namaFoto = $peserta['foto'];

    $foto = $_FILES['foto'] ?? null;

    // Memproses foto baru jika dipilih.
    if ($foto && $foto['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($foto['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Terjadi kesalahan saat upload foto.';

        } elseif ($foto['size'] > 1024 * 1024) {
            $errors[] = 'Ukuran foto maksimal 1 MB.';

        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($foto['tmp_name']);

            $daftarTipeFoto = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png'
            ];

            if (!isset($daftarTipeFoto[$mimeType])) {
                $errors[] = 'Foto harus JPG, JPEG, atau PNG.';
            } else {
                $namaFoto = bin2hex(random_bytes(16))
                    . '.' . $daftarTipeFoto[$mimeType];
            }
        }
    }

    // Menyimpan perubahan jika validasi berhasil.
    if (empty($errors)) {

        $folderUpload = __DIR__ . '/uploads/';
        $fotoBaruDisimpan = false;

        if ($namaFoto !== $peserta['foto']) {

            if (!is_dir($folderUpload)) {
                mkdir($folderUpload, 0755, true);
            }

            if (!move_uploaded_file(
                $foto['tmp_name'],
                $folderUpload . $namaFoto
            )) {
                $errors[] = 'Foto gagal disimpan.';
            } else {
                $fotoBaruDisimpan = true;
            }
        }

        if (empty($errors)) {

            $data = [
                'nama' => $nama,
                'email' => $email,
                'no_hp' => $noHp,
                'kampus' => $kampus,
                'divisi_id' => $divisiId,
                'foto' => $namaFoto,
                'status' => $status
            ];

            if ($pesertaRepository->update($id, $data)) {

                // Menghapus foto lama setelah perubahan berhasil.
                if (
                    $fotoBaruDisimpan &&
                    !empty($peserta['foto']) &&
                    is_file($folderUpload . $peserta['foto'])
                ) {
                    unlink($folderUpload . $peserta['foto']);
                }

                header('Location: detail.php?id=' . $id . '&success=1');
                exit;
            }

            // Menghapus foto baru jika update database gagal.
            if (
                $fotoBaruDisimpan &&
                is_file($folderUpload . $namaFoto)
            ) {
                unlink($folderUpload . $namaFoto);
            }

            $errors[] = 'Data peserta gagal diperbarui.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Data Peserta Magang</a>
            <span class="navbar-text text-white">
                <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>
            </span>
        </div>
    </nav>

    <main class="container py-4 py-lg-5">
        <div class="mb-4">
            <h1 class="h2 fw-bold mb-1">Edit Data Peserta</h1>
            <p class="text-secondary mb-0">Perbarui informasi peserta magang.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars(csrfGetToken(), ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama" class="form-label">Nama</label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                class="form-control"
                                value="<?= htmlspecialchars($_POST['nama'] ?? $peserta['nama']) ?>"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                value="<?= htmlspecialchars($_POST['email'] ?? $peserta['email']) ?>"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="no_hp" class="form-label">No HP</label>
                            <input
                                type="text"
                                id="no_hp"
                                name="no_hp"
                                class="form-control"
                                value="<?= htmlspecialchars($_POST['no_hp'] ?? $peserta['no_hp']) ?>"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="kampus" class="form-label">Kampus</label>
                            <input
                                type="text"
                                id="kampus"
                                name="kampus"
                                class="form-control"
                                value="<?= htmlspecialchars($_POST['kampus'] ?? $peserta['kampus']) ?>"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="divisi_id" class="form-label">Divisi</label>
                            <select name="divisi_id" id="divisi_id" class="form-select" required>
                                <?php foreach ($dataDivisi as $divisi): ?>
                                    <option
                                        value="<?= $divisi['id'] ?>"
                                        <?= (($_POST['divisi_id'] ?? $peserta['divisi_id']) == $divisi['id']) ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($divisi['nama_divisi']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <?php foreach ($daftarStatus as $pilihanStatus): ?>
                                    <option
                                        value="<?= $pilihanStatus ?>"
                                        <?= (($_POST['status'] ?? $peserta['status']) === $pilihanStatus) ? 'selected' : '' ?>
                                    >
                                        <?= $pilihanStatus ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label d-block">Foto saat ini</label>
                            <?php if (!empty($peserta['foto'])): ?>
                                <img
                                    src="uploads/<?= htmlspecialchars($peserta['foto']) ?>"
                                    alt="Foto peserta"
                                    width="100"
                                    height="100"
                                    class="rounded object-fit-cover mb-2"
                                >
                            <?php else: ?>
                                <p class="text-secondary">Belum ada foto.</p>
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <label for="foto" class="form-label">Ganti Foto</label>
                            <input
                                type="file"
                                id="foto"
                                name="foto"
                                class="form-control"
                                accept=".jpg,.jpeg,.png"
                            >
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="detail.php?id=<?= $id ?>" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>
