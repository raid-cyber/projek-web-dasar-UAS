<?php
require_once __DIR__ . '/../config/koneksi.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(BASE_URL . '/admin/produk.php');
cek_csrf();

$id = (int)($_POST['id'] ?? 0);
$s = $conn->prepare('SELECT foto FROM produk WHERE id = ?');
$s->bind_param('i', $id);
$s->execute();
$p = $s->get_result()->fetch_assoc();

if ($p) {
    try {
        $d = $conn->prepare('DELETE FROM produk WHERE id = ?');
        $d->bind_param('i', $id);
        $d->execute();
        hapus_foto($p['foto']);
        set_flash('sukses', 'Produk dihapus.');
    } catch (mysqli_sql_exception $ex) {
        set_flash('error', 'Produk tidak bisa dihapus karena sudah punya riwayat pesanan. Set stok ke 0 agar tidak bisa dipesan.');
    }
} else {
    set_flash('error', 'Produk tidak ditemukan.');
}
redirect(BASE_URL . '/admin/produk.php');
