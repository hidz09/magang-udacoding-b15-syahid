<?php

// Memulai session untuk menyimpan informasi login admin.
session_start();

require_once __DIR__ . '/config/csrf.php';

// Menghubungkan halaman login dengan database.
require_once __DIR__ . '/config/database.php';

// Jika admin sudah login, langsung arahkan ke halaman utama.
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// Variabel untuk menyimpan pesan kesalahan login.
$error = '';

// Memeriksa apakah form login dikirim menggunakan POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfValidateRequest();

    // Mengambil username dan password dari form login.
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Mencari akun admin berdasarkan username.
    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE username = :username LIMIT 1"
    );

    // Menjalankan query dengan username yang dimasukkan.
    $stmt->execute([
        'username' => $username
    ]);

    // Mengambil data admin dari database.
    $admin = $stmt->fetch();

    // Memeriksa apakah akun ditemukan dan password cocok dengan hash.
    if ($admin && password_verify($password, $admin['password'])) {

        // Mengganti ID session setelah login berhasil.
        // Ini membantu mencegah session fixation.
        session_regenerate_id(true);

        // Menyimpan ID admin ke session sebagai tanda sudah login.
        $_SESSION['admin_id'] = $admin['id'];

        // Menyimpan username admin untuk informasi session.
        $_SESSION['admin_username'] = $admin['username'];

        // Mengarahkan admin ke halaman utama CRUD.
        header('Location: index.php');
        exit;

    } else {

        // Menampilkan pesan jika username atau password salah.
        $error = 'Username atau password salah.';
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="card border-0 shadow-sm w-100" style="max-width: 420px;">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <h1 class="h2 fw-bold mb-2">Login Admin</h1>
                    <p class="text-secondary mb-0">Masuk untuk mengelola data peserta.</p>
                </div>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars(csrfGetToken(), ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </main>

</body>
</html>