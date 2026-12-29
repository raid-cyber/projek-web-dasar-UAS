<?php
require_once __DIR__ . '/../config/koneksi.php';
if (sudah_login()) redirect(BASE_URL . '/index.php');

$errors = [];
$nama = $username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $ulang    = $_POST['ulang'] ?? '';

    if ($nama === '' || mb_strlen($nama) > 100) $errors[] = 'Nama wajib diisi (maks. 100 karakter).';
    if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) $errors[] = 'Username 4-30 karakter: huruf, angka, atau garis bawah.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $ulang) $errors[] = 'Konfirmasi password tidak sama.';

    if (!$errors) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'Username sudah dipakai. Coba username lain.';
        }
    }
    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'pelanggan')");
        $stmt->bind_param('sss', $nama, $username, $hash);
        $stmt->execute();
        set_flash('sukses', 'Akun berhasil dibuat. Silakan masuk.');
        redirect(BASE_URL . '/auth/login.php');
    }
}

$judul = 'Daftar';
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-box">
    <h1>Buat akun</h1>
    <?php if ($errors): ?>
        <div class="notif error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" class="form kartu-form">
        <?= csrf_field() ?>
        <label>Nama lengkap <input type="text" name="nama" value="<?= e($nama) ?>" required></label>
        <label>Username <input type="text" name="username" value="<?= e($username) ?>" required></label>
        <label>Password <input type="password" name="password" required></label>
        <label>Ulangi password <input type="password" name="ulang" required></label>
        <button class="tombol" type="submit">Daftar</button>
        <p class="catatan">Sudah punya akun? <a href="login.php">Masuk</a></p>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
