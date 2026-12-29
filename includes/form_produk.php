<?php
// Partial form produk. Variabel: $p (array data), $kategori (result), $errors (array), $aksi (teks tombol)
?>
<?php if (!empty($errors)): ?>
    <div class="notif error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<form method="post" enctype="multipart/form-data" class="form kartu-form">
    <?= csrf_field() ?>
    <label>Nama produk
        <input type="text" name="nama_produk" value="<?= e($p['nama_produk']) ?>" required maxlength="150">
    </label>
    <label>Kategori
        <select name="kategori_id" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= (int)$k['id'] ?>" <?= (int)$p['kategori_id'] === (int)$k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <div class="dua-kolom">
        <label>Harga (Rp)
            <input type="number" name="harga" value="<?= e($p['harga']) ?>" min="0" max="9999999999" step="any" required>
        </label>
        <label>Stok
            <input type="number" name="stok" value="<?= e($p['stok']) ?>" min="0" required>
        </label>
    </div>
    <label>Deskripsi
        <textarea name="deskripsi" rows="5"><?= e($p['deskripsi']) ?></textarea>
    </label>
    <label>Foto produk (JPG, PNG, WEBP, maks. 2 MB)
        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
    </label>
    <?php if (!empty($p['foto'])): ?>
        <div class="foto-saat-ini">
            <?= tampil_foto($p['foto'], $p['nama_produk'], 'mini') ?>
            <span>Foto saat ini. Pilih file baru untuk menggantinya.</span>
        </div>
    <?php endif; ?>
    <div class="aksi-form">
        <button class="tombol" type="submit"><?= e($aksi) ?></button>
        <a class="tombol garis" href="<?= BASE_URL ?>/admin/produk.php">Batal</a>
    </div>
</form>
