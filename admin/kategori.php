<?php
require_once __DIR__ . '/../config/koneksi.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama_kategori'] ?? '');

    if ($aksi === 'tambah' || $aksi === 'ubah') {
        if ($nama === '' || mb_strlen($nama) > 100) {
            set_flash('error', 'Nama kategori wajib diisi (maks. 100 karakter).');
        } elseif ($aksi === 'tambah') {
            $s = $conn->prepare('INSERT INTO kategori (nama_kategori) VALUES (?)');
            $s->bind_param('s', $nama);
            $s->execute();
            set_flash('sukses', 'Kategori ditambahkan.');
        } else {
            $s = $conn->prepare('UPDATE kategori SET nama_kategori = ? WHERE id = ?');
            $s->bind_param('si', $nama, $id);
            $s->execute();
            set_flash('sukses', 'Kategori diperbarui.');
        }
    } elseif ($aksi === 'hapus') {
        try {
            $s = $conn->prepare('DELETE FROM kategori WHERE id = ?');
            $s->bind_param('i', $id);
            $s->execute();
            set_flash('sukses', 'Kategori dihapus.');
        } catch (mysqli_sql_exception $ex) {
            set_flash('error', 'Kategori tidak bisa dihapus karena masih dipakai produk. Pindahkan atau hapus produknya dulu.');
        }
    }
    redirect(BASE_URL . '/admin/kategori.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $s = $conn->prepare('SELECT * FROM kategori WHERE id = ?');
    $s->bind_param('i', $eid);
    $s->execute();
    $edit = $s->get_result()->fetch_assoc();
}

$data = $conn->query('SELECT k.*, (SELECT COUNT(*) FROM produk p WHERE p.kategori_id = k.id) AS jml FROM kategori k ORDER BY k.nama_kategori');

$judul = 'Kategori';
require __DIR__ . '/../includes/header.php';
?>
<h1>Kategori</h1>
<form method="post" class="form baris">
    <?= csrf_field() ?>
    <input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'tambah' ?>">
    <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
    <input type="text" name="nama_kategori" value="<?= e($edit['nama_kategori'] ?? '') ?>" placeholder="Nama kategori" aria-label="Nama kategori" required>
    <button class="tombol" type="submit"><?= $edit ? 'Simpan perubahan' : 'Tambah kategori' ?></button>
    <?php if ($edit): ?><a class="tombol garis" href="kategori.php">Batal</a><?php endif; ?>
</form>

<div class="tabel-wrap">
<table class="tabel">
    <thead><tr><th>Nama kategori</th><th>Jumlah produk</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($data as $k): ?>
        <tr>
            <td><?= e($k['nama_kategori']) ?></td>
            <td><?= (int)$k['jml'] ?></td>
            <td class="aksi">
                <a class="tombol kecil garis" href="kategori.php?edit=<?= (int)$k['id'] ?>">Ubah</a>
                <form method="post" onsubmit="return confirm('Hapus kategori ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                    <button class="tombol kecil bahaya" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
