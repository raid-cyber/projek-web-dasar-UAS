<?php
require_once __DIR__ . '/../config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM produk WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) {
    set_flash('error', 'Produk tidak ditemukan.');
    redirect(BASE_URL . '/index.php');
}
if ($p['stok'] < 1) {
    set_flash('error', 'Maaf, stok produk ini sedang habis.');
    redirect(BASE_URL . '/pages/detail.php?id=' . $id);
}

$errors = [];
$nama   = $_SESSION['nama'] ?? '';
$no_hp  = '';
$alamat = '';
$jumlah = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama   = trim($_POST['nama_pemesan'] ?? '');
    $no_hp  = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $jumlah = (int)($_POST['jumlah'] ?? 0);

    if ($nama === '' || mb_strlen($nama) > 100) $errors[] = 'Nama pemesan wajib diisi.';
    if (!preg_match('/^[0-9+\-\s]{8,20}$/', $no_hp)) $errors[] = 'Nomor HP tidak valid (8-20 digit).';
    if ($alamat === '') $errors[] = 'Alamat pengiriman wajib diisi.';
    if ($jumlah < 1) $errors[] = 'Jumlah minimal 1.';

    if (!$errors) {
        $conn->begin_transaction();
        try {
            // Kunci baris produk agar stok konsisten saat ada pemesan bersamaan
            $s = $conn->prepare('SELECT harga, stok FROM produk WHERE id = ? FOR UPDATE');
            $s->bind_param('i', $id);
            $s->execute();
            $terbaru = $s->get_result()->fetch_assoc();

            if ($jumlah > (int)$terbaru['stok']) {
                $conn->rollback();
                $errors[] = 'Jumlah melebihi stok. Stok tersisa ' . (int)$terbaru['stok'] . '.';
            } else {
                $total = $terbaru['harga'] * $jumlah;
                $uid = $_SESSION['user_id'] ?? null;
                $ins = $conn->prepare('INSERT INTO pesanan (produk_id, user_id, nama_pemesan, no_hp, alamat, jumlah, total) VALUES (?, ?, ?, ?, ?, ?, ?)');
                $ins->bind_param('iisssid', $id, $uid, $nama, $no_hp, $alamat, $jumlah, $total);
                $ins->execute();
                $no_pesanan = $conn->insert_id;

                $upd = $conn->prepare('UPDATE produk SET stok = stok - ? WHERE id = ?');
                $upd->bind_param('ii', $jumlah, $id);
                $upd->execute();
                $conn->commit();

                set_flash('sukses', 'Pesanan #' . $no_pesanan . ' berhasil dibuat. Penjual akan menghubungi Anda lewat nomor HP yang diisi.');
                redirect(BASE_URL . '/index.php');
            }
        } catch (Throwable $ex) {
            $conn->rollback();
            $errors[] = 'Pesanan gagal disimpan. Silakan coba lagi.';
        }
    }
}

$judul = 'Pesan ' . $p['nama_produk'];
require __DIR__ . '/../includes/header.php';
?>
<p><a href="detail.php?id=<?= (int)$p['id'] ?>">&larr; Kembali ke detail produk</a></p>
<h1>Form pemesanan</h1>
<div class="pesan-grid">
    <aside class="ringkasan">
        <?= tampil_foto($p['foto'], $p['nama_produk'], 'mini') ?>
        <div>
            <strong><?= e($p['nama_produk']) ?></strong>
            <p class="harga"><?= rupiah($p['harga']) ?></p>
            <p class="stok ada">Stok <?= (int)$p['stok'] ?></p>
        </div>
    </aside>
    <div>
        <?php if ($errors): ?>
            <div class="notif error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <form method="post" class="form kartu-form">
            <?= csrf_field() ?>
            <label>Nama pemesan <input type="text" name="nama_pemesan" value="<?= e($nama) ?>" required></label>
            <label>Nomor HP <input type="tel" name="no_hp" value="<?= e($no_hp) ?>" required placeholder="08xxxxxxxxxx"></label>
            <label>Alamat pengiriman <textarea name="alamat" rows="3" required><?= e($alamat) ?></textarea></label>
            <label>Jumlah <input type="number" name="jumlah" value="<?= (int)$jumlah ?>" min="1" max="<?= (int)$p['stok'] ?>" required></label>
            <button class="tombol" type="submit">Kirim pesanan</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
