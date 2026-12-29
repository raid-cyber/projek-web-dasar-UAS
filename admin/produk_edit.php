<?php
require_once __DIR__ . '/../config/koneksi.php';
wajib_admin();

$id = (int)($_GET['id'] ?? 0);
$s = $conn->prepare('SELECT * FROM produk WHERE id = ?');
$s->bind_param('i', $id);
$s->execute();
$p = $s->get_result()->fetch_assoc();
if (!$p) {
    set_flash('error', 'Produk tidak ditemukan.');
    redirect(BASE_URL . '/admin/produk.php');
}

$errors = [];
$foto_lama = $p['foto'];
$kategori = $conn->query('SELECT * FROM kategori ORDER BY nama_kategori');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $p['nama_produk'] = trim($_POST['nama_produk'] ?? '');
    $p['kategori_id'] = (int)($_POST['kategori_id'] ?? 0);
    $p['harga']       = $_POST['harga'] ?? '';
    $p['stok']        = (int)($_POST['stok'] ?? 0);
    $p['deskripsi']   = trim($_POST['deskripsi'] ?? '');

    $errors = validasi_produk($conn, $p);

    // Foto hanya diunggah jika data lain sudah valid
    $foto = $foto_lama;
    if (!$errors) {
        $foto = upload_foto($_FILES['foto'] ?? null, $err_foto, $foto_lama);
        if ($foto === false) $errors[] = $err_foto;
    }

    if (!$errors) {
        $u = $conn->prepare('UPDATE produk SET kategori_id = ?, nama_produk = ?, deskripsi = ?, harga = ?, stok = ?, foto = ? WHERE id = ?');
        $harga = (float)$p['harga'];
        $u->bind_param('issdisi', $p['kategori_id'], $p['nama_produk'], $p['deskripsi'], $harga, $p['stok'], $foto, $id);
        $u->execute();
        set_flash('sukses', 'Produk diperbarui.');
        redirect(BASE_URL . '/admin/produk.php');
    }
    $p['foto'] = $foto_lama;
}

$judul = 'Ubah produk';
$aksi = 'Simpan perubahan';
require __DIR__ . '/../includes/header.php';
?>
<h1>Ubah produk</h1>
<?php require __DIR__ . '/../includes/form_produk.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
