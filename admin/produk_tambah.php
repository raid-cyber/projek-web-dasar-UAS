<?php
require_once __DIR__ . '/../config/koneksi.php';
wajib_admin();

$errors = [];
$p = ['nama_produk' => '', 'kategori_id' => 0, 'harga' => '', 'stok' => 0, 'deskripsi' => '', 'foto' => null];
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
    $foto = null;
    if (!$errors) {
        $foto = upload_foto($_FILES['foto'] ?? null, $err_foto, null);
        if ($foto === false) $errors[] = $err_foto;
    }

    if (!$errors) {
        $s = $conn->prepare('INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, stok, foto) VALUES (?, ?, ?, ?, ?, ?)');
        $harga = (float)$p['harga'];
        $s->bind_param('issdis', $p['kategori_id'], $p['nama_produk'], $p['deskripsi'], $harga, $p['stok'], $foto);
        $s->execute();
        set_flash('sukses', 'Produk ditambahkan.');
        redirect(BASE_URL . '/admin/produk.php');
    }
}

$judul = 'Tambah produk';
$aksi = 'Simpan produk';
require __DIR__ . '/../includes/header.php';
?>
<h1>Tambah produk</h1>
<?php require __DIR__ . '/../includes/form_produk.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
