<?php
// Variabel opsional: $judul (judul halaman)
$judul_halaman = isset($judul) ? $judul . ' | Warung Lokal' : 'Warung Lokal - Katalog UMKM';
$flash = ambil_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul_halaman) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="wadah bar">
        <a class="merek" href="<?= BASE_URL ?>/index.php">Warung Lokal</a>
        <input type="checkbox" id="menu-toggle" class="menu-toggle" aria-label="Buka menu">
        <label for="menu-toggle" class="menu-tombol">Menu</label>
        <nav class="nav" aria-label="Navigasi utama">
            <a href="<?= BASE_URL ?>/index.php">Katalog</a>
            <?php if (is_admin()): ?>
                <a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
                <a href="<?= BASE_URL ?>/admin/produk.php">Produk</a>
                <a href="<?= BASE_URL ?>/admin/kategori.php">Kategori</a>
                <a href="<?= BASE_URL ?>/admin/pesanan.php">Pesanan</a>
            <?php elseif (sudah_login()): ?>
                <a href="<?= BASE_URL ?>/pages/pesanan_saya.php">Pesanan saya</a>
            <?php endif; ?>
            <?php if (sudah_login()): ?>
                <span class="nama-user"><?= e($_SESSION['nama']) ?></span>
                <a class="tombol kecil garis" href="<?= BASE_URL ?>/auth/logout.php">Keluar</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/login.php">Masuk</a>
                <a class="tombol kecil" href="<?= BASE_URL ?>/auth/register.php">Daftar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="wadah utama">
<?php if ($flash): ?>
    <div class="notif <?= e($flash['tipe']) ?>" role="status"><?= e($flash['pesan']) ?></div>
<?php endif; ?>
