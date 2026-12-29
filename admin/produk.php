<?php
require_once __DIR__ . '/../config/koneksi.php';
wajib_admin();

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = $conn->prepare('SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON p.kategori_id = k.id WHERE p.nama_produk LIKE ? ORDER BY p.id DESC');
    $stmt->bind_param('s', $like);
} else {
    $stmt = $conn->prepare('SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON p.kategori_id = k.id ORDER BY p.id DESC');
}
$stmt->execute();
$data = $stmt->get_result();

$judul = 'Kelola produk';
require __DIR__ . '/../includes/header.php';
?>
<div class="judul-aksi">
    <h1>Produk</h1>
    <a class="tombol" href="produk_tambah.php">Tambah produk</a>
</div>
<form method="get" class="filter">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama produk" aria-label="Cari produk">
    <button class="tombol" type="submit">Cari</button>
    <?php if ($q !== ''): ?><a class="tombol garis" href="produk.php">Atur ulang</a><?php endif; ?>
</form>

<?php if ($data->num_rows === 0): ?>
    <div class="kosong"><p>Belum ada produk<?= $q !== '' ? ' yang cocok' : '' ?>.</p></div>
<?php else: ?>
<div class="tabel-wrap">
<table class="tabel">
    <thead><tr><th>Foto</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($data as $p): ?>
        <tr>
            <td><?= tampil_foto($p['foto'], $p['nama_produk'], 'mini') ?></td>
            <td><?= e($p['nama_produk']) ?></td>
            <td><?= e($p['nama_kategori']) ?></td>
            <td><?= rupiah($p['harga']) ?></td>
            <td><?= (int)$p['stok'] ?></td>
            <td class="aksi">
                <a class="tombol kecil garis" href="produk_edit.php?id=<?= (int)$p['id'] ?>">Ubah</a>
                <form method="post" action="produk_hapus.php" onsubmit="return confirm('Hapus produk ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button class="tombol kecil bahaya" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
