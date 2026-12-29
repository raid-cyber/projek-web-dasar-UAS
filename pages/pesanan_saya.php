<?php
require_once __DIR__ . '/../config/koneksi.php';
wajib_login();

$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare('SELECT ps.*, p.nama_produk FROM pesanan ps JOIN produk p ON ps.produk_id = p.id WHERE ps.user_id = ? ORDER BY ps.created_at DESC');
$stmt->bind_param('i', $uid);
$stmt->execute();
$data = $stmt->get_result();

$judul = 'Pesanan saya';
require __DIR__ . '/../includes/header.php';
?>
<h1>Pesanan saya</h1>
<?php if ($data->num_rows === 0): ?>
    <div class="kosong"><p>Anda belum punya pesanan.</p><a class="tombol" href="<?= BASE_URL ?>/index.php">Lihat katalog</a></div>
<?php else: ?>
<div class="tabel-wrap">
<table class="tabel">
    <thead><tr><th>No.</th><th>Produk</th><th>Jumlah</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
    <tbody>
    <?php foreach ($data as $r): ?>
        <tr>
            <td>#<?= (int)$r['id'] ?></td>
            <td><?= e($r['nama_produk']) ?></td>
            <td><?= (int)$r['jumlah'] ?></td>
            <td><?= rupiah($r['total']) ?></td>
            <td><span class="status s-<?= strtolower(e($r['status'])) ?>"><?= e($r['status']) ?></span></td>
            <td><?= e(date('d M Y H:i', strtotime($r['created_at']))) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
