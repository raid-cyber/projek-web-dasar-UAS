<?php
require_once __DIR__ . '/../config/koneksi.php';
wajib_admin();

$jml_produk   = $conn->query('SELECT COUNT(*) c FROM produk')->fetch_assoc()['c'];
$jml_kategori = $conn->query('SELECT COUNT(*) c FROM kategori')->fetch_assoc()['c'];
$jml_baru     = $conn->query("SELECT COUNT(*) c FROM pesanan WHERE status='Baru'")->fetch_assoc()['c'];
$omzet        = $conn->query("SELECT COALESCE(SUM(total),0) c FROM pesanan WHERE status='Selesai'")->fetch_assoc()['c'];
$terbaru      = $conn->query('SELECT ps.*, p.nama_produk FROM pesanan ps JOIN produk p ON ps.produk_id = p.id ORDER BY ps.created_at DESC LIMIT 5');

$menipis      = $conn->query('SELECT id, nama_produk, stok FROM produk WHERE stok <= 10 ORDER BY stok, nama_produk');

$judul = 'Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<h1>Dashboard admin</h1>
<section class="ringkas">
    <div class="stat"><span class="angka"><?= (int)$jml_baru ?></span><span>Pesanan baru</span></div>
    <div class="stat"><span class="angka"><?= (int)$jml_produk ?></span><span>Produk</span></div>
    <div class="stat"><span class="angka"><?= (int)$jml_kategori ?></span><span>Kategori</span></div>
    <div class="stat"><span class="angka"><?= rupiah($omzet) ?></span><span>Penjualan selesai</span></div>
</section>

<?php if ($menipis->num_rows > 0): ?>
<h2>Stok menipis</h2>
<ul>
    <?php foreach ($menipis as $m): ?>
        <li><a href="produk_edit.php?id=<?= (int)$m['id'] ?>"><?= e($m['nama_produk']) ?></a>: sisa <?= (int)$m['stok'] ?></li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>

<h2>Pesanan terbaru</h2>
<?php if ($terbaru->num_rows === 0): ?>
    <div class="kosong"><p>Belum ada pesanan masuk.</p></div>
<?php else: ?>
<div class="tabel-wrap">
<table class="tabel">
    <thead><tr><th>No.</th><th>Pemesan</th><th>Produk</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($terbaru as $r): ?>
        <tr>
            <td>#<?= (int)$r['id'] ?></td>
            <td><?= e($r['nama_pemesan']) ?></td>
            <td><?= e($r['nama_produk']) ?> &times; <?= (int)$r['jumlah'] ?></td>
            <td><?= rupiah($r['total']) ?></td>
            <td><span class="status s-<?= strtolower(e($r['status'])) ?>"><?= e($r['status']) ?></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<p><a class="tombol garis" href="pesanan.php">Kelola semua pesanan</a></p>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
