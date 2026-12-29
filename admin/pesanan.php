<?php
require_once __DIR__ . '/../config/koneksi.php';
wajib_admin();

$status_valid = ['Baru', 'Diproses', 'Selesai', 'Dibatalkan'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $id     = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (in_array($status, $status_valid, true)) {
        $conn->begin_transaction();
        try {
            $s = $conn->prepare('SELECT status, produk_id, jumlah FROM pesanan WHERE id = ? FOR UPDATE');
            $s->bind_param('i', $id);
            $s->execute();
            $lama = $s->get_result()->fetch_assoc();

            if ($lama && $lama['status'] !== $status) {
                // Pesanan dibatalkan: kembalikan stok. Dibuka lagi dari batal: kurangi stok.
                if ($status === 'Dibatalkan') {
                    $r = $conn->prepare('UPDATE produk SET stok = stok + ? WHERE id = ?');
                    $r->bind_param('ii', $lama['jumlah'], $lama['produk_id']);
                    $r->execute();
                } elseif ($lama['status'] === 'Dibatalkan') {
                    $r = $conn->prepare('UPDATE produk SET stok = stok - ? WHERE id = ? AND stok >= ?');
                    $r->bind_param('iii', $lama['jumlah'], $lama['produk_id'], $lama['jumlah']);
                    $r->execute();
                    if ($r->affected_rows === 0) {
                        throw new Exception('Stok tidak cukup untuk membuka kembali pesanan ini.');
                    }
                }
                $u = $conn->prepare('UPDATE pesanan SET status = ? WHERE id = ?');
                $u->bind_param('si', $status, $id);
                $u->execute();
            }
            $conn->commit();
            set_flash('sukses', 'Status pesanan #' . $id . ' diperbarui.');
        } catch (Throwable $ex) {
            $conn->rollback();
            set_flash('error', $ex->getMessage());
        }
    }
    redirect(BASE_URL . '/admin/pesanan.php' . (!empty($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
}

$filter = $_GET['status'] ?? '';
$sql = 'SELECT ps.*, p.nama_produk FROM pesanan ps JOIN produk p ON ps.produk_id = p.id';
if (in_array($filter, $status_valid, true)) {
    $stmt = $conn->prepare($sql . ' WHERE ps.status = ? ORDER BY ps.created_at DESC');
    $stmt->bind_param('s', $filter);
} else {
    $stmt = $conn->prepare($sql . ' ORDER BY ps.created_at DESC');
}
$stmt->execute();
$data = $stmt->get_result();

$judul = 'Kelola pesanan';
require __DIR__ . '/../includes/header.php';
?>
<h1>Pesanan masuk</h1>
<form method="get" class="filter">
    <select name="status" aria-label="Filter status">
        <option value="">Semua status</option>
        <?php foreach ($status_valid as $sv): ?>
            <option value="<?= e($sv) ?>" <?= $filter === $sv ? 'selected' : '' ?>><?= e($sv) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="tombol" type="submit">Terapkan</button>
</form>

<?php if ($data->num_rows === 0): ?>
    <div class="kosong"><p>Tidak ada pesanan<?= $filter ? ' dengan status ' . e($filter) : '' ?>.</p></div>
<?php else: ?>
<div class="tabel-wrap">
<table class="tabel">
    <thead><tr><th>No.</th><th>Pemesan</th><th>Produk</th><th>Total</th><th>Tanggal</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($data as $r): ?>
        <tr>
            <td>#<?= (int)$r['id'] ?></td>
            <td>
                <strong><?= e($r['nama_pemesan']) ?></strong><br>
                <small><?= e($r['no_hp']) ?></small><br>
                <small><?= nl2br(e($r['alamat'])) ?></small>
            </td>
            <td><?= e($r['nama_produk']) ?> &times; <?= (int)$r['jumlah'] ?></td>
            <td><?= rupiah($r['total']) ?></td>
            <td><?= e(date('d M Y H:i', strtotime($r['created_at']))) ?></td>
            <td>
                <form method="post" class="ubah-status">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <select name="status" aria-label="Status pesanan #<?= (int)$r['id'] ?>">
                        <?php foreach ($status_valid as $sv): ?>
                            <option value="<?= e($sv) ?>" <?= $r['status'] === $sv ? 'selected' : '' ?>><?= e($sv) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="tombol kecil" type="submit">Simpan</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
