<?php
require_once __DIR__ . '/config/koneksi.php';

$q   = trim($_GET['q'] ?? '');
$kat = (int)($_GET['kategori'] ?? 0);

// Daftar putih urutan: nilai dari URL tidak pernah masuk langsung ke SQL
$pilihan_urut = [
    'baru'     => ['Terbaru', 'p.created_at DESC, p.id DESC'],
    'murah'    => ['Harga termurah', 'p.harga ASC, p.id DESC'],
    'mahal'    => ['Harga termahal', 'p.harga DESC, p.id DESC'],
];
$urut = $_GET['urut'] ?? 'baru';
if (!is_string($urut) || !isset($pilihan_urut[$urut])) $urut = 'baru';

$sql = ' FROM produk p JOIN kategori k ON p.kategori_id = k.id WHERE 1=1';
$tipe = '';
$param = [];
if ($q !== '') {
    $sql .= ' AND (p.nama_produk LIKE ? OR p.deskripsi LIKE ?)';
    $like = '%' . $q . '%';
    $tipe .= 'ss';
    array_push($param, $like, $like);
}
if ($kat > 0) {
    $sql .= ' AND p.kategori_id = ?';
    $tipe .= 'i';
    $param[] = $kat;
}
// Pagination: hitung total, lalu ambil satu halaman
$per_halaman = 8;
$hitung = $conn->prepare('SELECT COUNT(*) c' . $sql);
if ($param) $hitung->bind_param($tipe, ...$param);
$hitung->execute();
$total_halaman = max(1, (int)ceil($hitung->get_result()->fetch_assoc()['c'] / $per_halaman));
$halaman = min($total_halaman, max(1, (int)($_GET['hal'] ?? 1)));

$stmt = $conn->prepare('SELECT p.*, k.nama_kategori' . $sql . ' ORDER BY ' . $pilihan_urut[$urut][1] . ' LIMIT ? OFFSET ?');
$tipe .= 'ii';
array_push($param, $per_halaman, ($halaman - 1) * $per_halaman);
if ($param) $stmt->bind_param($tipe, ...$param);
$stmt->execute();
$produk = $stmt->get_result();
$daftar_kategori = $conn->query('SELECT * FROM kategori ORDER BY nama_kategori');

$judul = 'Katalog';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Produk pilihan dari pelaku usaha lokal</h1>
    <p>Pilih produk, isi data pemesan, dan pesanan langsung masuk ke penjual.</p>
</section>

<section aria-label="Cari dan filter produk">
    <form method="get" class="filter">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama atau deskripsi produk" aria-label="Kata kunci">
        <select name="kategori" aria-label="Kategori">
            <option value="0">Semua kategori</option>
            <?php foreach ($daftar_kategori as $k): ?>
                <option value="<?= (int)$k['id'] ?>" <?= $kat === (int)$k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="urut" aria-label="Urutkan">
            <?php foreach ($pilihan_urut as $kunci => $u): ?>
                <option value="<?= e($kunci) ?>" <?= $urut === $kunci ? 'selected' : '' ?>><?= e($u[0]) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="tombol" type="submit">Cari</button>
        <?php if ($q !== '' || $kat > 0): ?><a class="tombol garis" href="index.php">Atur ulang</a><?php endif; ?>
    </form>
</section>

<section aria-label="Daftar produk">
    <?php if ($produk->num_rows === 0): ?>
        <div class="kosong">
            <p>Tidak ada produk yang cocok dengan pencarian Anda.</p>
            <a class="tombol garis" href="index.php">Lihat semua produk</a>
        </div>
    <?php else: ?>
    <div class="grid-produk">
        <?php foreach ($produk as $p): ?>
        <article class="kartu-produk">
            <a href="pages/detail.php?id=<?= (int)$p['id'] ?>" class="gambar-tautan">
                <?= tampil_foto($p['foto'], $p['nama_produk']) ?>
            </a>
            <div class="isi">
                <span class="label-kat"><?= e($p['nama_kategori']) ?></span>
                <h2><a href="pages/detail.php?id=<?= (int)$p['id'] ?>"><?= e($p['nama_produk']) ?></a></h2>
                <p class="harga"><?= rupiah($p['harga']) ?></p>
                <?php if ($p['stok'] > 0): ?>
                    <p class="stok ada">Stok <?= (int)$p['stok'] ?></p>
                    <a class="tombol" href="pages/pesan.php?id=<?= (int)$p['id'] ?>">Pesan</a>
                <?php else: ?>
                    <p class="stok habis">Stok habis</p>
                <?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php if ($total_halaman > 1): ?>
    <nav class="halaman" aria-label="Halaman katalog">
        <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
            <a class="tombol kecil <?= $i === $halaman ? '' : 'garis' ?>" href="?<?= e(http_build_query(['q' => $q, 'kategori' => $kat, 'urut' => $urut, 'hal' => $i])) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
