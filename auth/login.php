<?php
require_once __DIR__ . '/../config/koneksi.php';
if (sudah_login()) redirect(BASE_URL . '/index.php');

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT id, nama, password, role FROM users WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];
        set_flash('sukses', 'Selamat datang, ' . $user['nama'] . '.');
        redirect($user['role'] === 'admin' ? BASE_URL . '/admin/dashboard.php' : BASE_URL . '/index.php');
    }
    $error = 'Username atau password salah.';
}

$judul = 'Masuk';
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-box">
    <h1>Masuk</h1>
    <?php if ($error): ?><div class="notif error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form kartu-form">
        <?= csrf_field() ?>
        <label>Username <input type="text" name="username" value="<?= e($username) ?>" required autofocus></label>
        <label>Password <input type="password" name="password" required></label>
        <button class="tombol" type="submit">Masuk</button>
        <p class="catatan">Belum punya akun? <a href="register.php">Daftar</a></p>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
