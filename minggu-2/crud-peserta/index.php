<?php

// Memeriksa apakah admin sudah login sebelum halaman ditampilkan.
require_once __DIR__ . '/auth/auth.php';
require_once __DIR__ . '/config/csrf.php';
// Memanggil koneksi database PDO.
require_once __DIR__ . '/config/database.php';
// Memanggil class PesertaRepository.
require_once __DIR__ . '/classes/PesertaRepository.php';

$pesertaRepository = new PesertaRepository($pdo);

// Mengambil kata kunci pencarian.
$keyword = trim($_GET['q'] ?? '');

// Mengambil filter divisi.
$divisiId = filter_input(
    INPUT_GET,
    'divisi_id',
    FILTER_VALIDATE_INT
);

$divisiId = $divisiId && $divisiId > 0 ? $divisiId : 0;

// Mengatur pagination.
$limit = 5;

$page = filter_input(
    INPUT_GET,
    'page',
    FILTER_VALIDATE_INT
);

$page = $page && $page > 0 ? $page : 1;

// Mengambil data divisi untuk pilihan filter.
$dataDivisi = $pesertaRepository->getDivisi();

// Menghitung jumlah seluruh data sesuai pencarian dan filter.
$totalData = $pesertaRepository->countAll($keyword, $divisiId);

// Menghitung jumlah halaman.
$totalHalaman = max(1, (int) ceil($totalData / $limit));

// Memastikan halaman tidak melebihi jumlah halaman tersedia.
$page = min($page, $totalHalaman);

// Menghitung posisi awal data.
$offset = ($page - 1) * $limit;

// Mengambil data peserta sesuai pencarian, filter, dan pagination.
$dataPeserta = $pesertaRepository->getPaginated(
    $keyword,
    $divisiId,
    $limit,
    $offset
);

// Membuat URL pagination agar pencarian dan filter tetap terbawa.
function urlHalaman($halaman, $keyword, $divisiId)
{
    return '?' . http_build_query([
        'q' => $keyword,
        'divisi_id' => $divisiId,
        'page' => $halaman
    ]);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta Magang</title>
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
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold mb-1">Data Peserta Magang</h1>
                <p class="text-secondary mb-0">Kelola data peserta magang.</p>
            </div>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Peserta</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success" role="alert">Data peserta berhasil ditambahkan.</div>
        <?php endif; ?>

        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success" role="alert">Data peserta berhasil diperbarui.</div>
        <?php endif; ?>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success" role="alert">Data peserta berhasil dihapus.</div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form action="" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-6 col-lg-5">
                        <label for="keyword" class="form-label">Cari peserta</label>
                        <input
                            type="text"
                            id="keyword"
                            name="q"
                            class="form-control"
                            placeholder="Cari nama atau kampus..."
                            value="<?= htmlspecialchars($keyword) ?>"
                        >
                    </div>
                    <div class="col-md-4 col-lg-4">
                        <label for="divisi" class="form-label">Divisi</label>
                        <select name="divisi_id" id="divisi" class="form-select">
                            <option value="0">Semua Divisi</option>
                            <?php foreach ($dataDivisi as $divisi): ?>
                                <option
                                    value="<?= (int) $divisi['id'] ?>"
                                    <?= $divisiId === (int) $divisi['id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($divisi['nama_divisi']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <a href="index.php" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Foto</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Email</th>
                                <th scope="col">No HP</th>
                                <th scope="col">Kampus</th>
                                <th scope="col">Divisi</th>
                                <th scope="col">Status</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dataPeserta)): ?>
                                <tr>
                                    <td colspan="9" class="text-center text-secondary py-5">
                                        Belum ada data peserta.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = $offset + 1; ?>
                                <?php foreach ($dataPeserta as $peserta): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <?php if (!empty($peserta['foto'])): ?>
                                                <img
                                                    src="uploads/<?= rawurlencode($peserta['foto']) ?>"
                                                    alt="Foto peserta"
                                                    width="48"
                                                    height="48"
                                                    class="rounded object-fit-cover"
                                                >
                                            <?php else: ?>
                                                <span class="text-secondary small">Tidak ada foto</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-semibold"><?= htmlspecialchars($peserta['nama']) ?></td>
                                        <td><?= htmlspecialchars($peserta['email']) ?></td>
                                        <td><?= htmlspecialchars($peserta['no_hp']) ?></td>
                                        <td><?= htmlspecialchars($peserta['kampus']) ?></td>
                                        <td><?= htmlspecialchars($peserta['nama_divisi']) ?></td>
                                        <td><span class="badge text-bg-secondary"><?= htmlspecialchars($peserta['status']) ?></span></td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="detail.php?id=<?= (int) $peserta['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                    Detail
                                                </a>
                                                <a href="edit.php?id=<?= (int) $peserta['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                                    Edit
                                                </a>
                                                <form
                                                    action="hapus.php"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus peserta ini?')"
                                                >
                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= htmlspecialchars(csrfGetToken(), ENT_QUOTES, 'UTF-8') ?>"
                                                    >
                                                    <input
                                                        type="hidden"
                                                        name="id"
                                                        value="<?= (int) $peserta['id'] ?>"
                                                    >
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                <p class="text-secondary small mb-0">Total data: <?= $totalData ?> peserta</p>

                <?php if ($totalHalaman > 1): ?>
                    <nav aria-label="Navigasi halaman">
                        <ul class="pagination pagination-sm mb-0">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?= htmlspecialchars(urlHalaman($page - 1, $keyword, $divisiId)) ?>">
                                        Sebelumnya
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
                                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                    <?php if ($i === $page): ?>
                                        <span class="page-link"><?= $i ?></span>
                                    <?php else: ?>
                                        <a class="page-link" href="<?= htmlspecialchars(urlHalaman($i, $keyword, $divisiId)) ?>">
                                            <?= $i ?>
                                        </a>
                                    <?php endif; ?>
                                </li>
                            <?php endfor; ?>

                            <?php if ($page < $totalHalaman): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?= htmlspecialchars(urlHalaman($page + 1, $keyword, $divisiId)) ?>">
                                        Selanjutnya
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </main>

</body>

</html>
