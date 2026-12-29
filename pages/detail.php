<?php
require_once __DIR__ . '/../config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON p.kategori_id = k.id WHERE p.id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) {
    set_flash('error', 'Produk tidak ditemukan.');
    redirect(BASE_URL . '/index.php');
}

$judul = $p['nama_produk'];
require __DIR__ . '/../includes/header.php';
?>
<p><a href="<?= BASE_URL ?>/index.php">&larr; Kembali ke katalog</a></p>
<article class="detail">
    <div class="detail-foto"><?= tampil_foto($p['foto'], $p['nama_produk'], 'foto-besar') ?></div>
    <div class="detail-info">
        <span class="label-kat"><?= e($p['nama_kategori']) ?></span>
        <h1><?= e($p['nama_produk']) ?></h1>
        <p class="harga besar"><?= rupiah($p['harga']) ?></p>
        <?php if ($p['stok'] > 0): ?>
            <p class="stok ada">Stok tersedia: <?= (int)$p['stok'] ?></p>
        <?php else: ?>
            <p class="stok habis">Stok habis</p>
        <?php endif; ?>
        <p class="deskripsi"><?= nl2br(e($p['deskripsi'])) ?></p>
        <?php if ($p['stok'] > 0): ?>
            <a class="tombol" href="pesan.php?id=<?= (int)$p['id'] ?>">Pesan produk ini</a>
        <?php endif; ?>
    </div>
</article>
<?php require __DIR__ . '/../includes/footer.php'; ?>
