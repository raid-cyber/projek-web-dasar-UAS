<?php
// Escape output (cegah XSS)
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Pesan sekali tampil (flash message)
function set_flash($tipe, $pesan) {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambil_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function sudah_login() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return ($_SESSION['role'] ?? '') === 'admin';
}

function wajib_login() {
    if (!sudah_login()) {
        set_flash('error', 'Silakan masuk terlebih dahulu.');
        redirect(BASE_URL . '/auth/login.php');
    }
}

function wajib_admin() {
    if (!is_admin()) {
        set_flash('error', 'Halaman ini khusus admin.');
        redirect(BASE_URL . '/auth/login.php');
    }
}

// Token CSRF sederhana untuk form POST
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function cek_csrf() {
    $kirim = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $kirim)) {
        http_response_code(419);
        die('Sesi formulir tidak valid. Kembali dan muat ulang halaman.');
    }
}

/**
 * Upload foto dengan validasi ekstensi, MIME, dan ukuran.
 * Mengembalikan nama file baru, atau $lama jika tidak ada file diunggah.
 * Jika gagal, $error terisi dan mengembalikan false.
 */
function upload_foto($file, &$error, $lama = null) {
    $error = '';
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $lama;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload gagal (kode ' . $file['error'] . ').';
        return false;
    }
    $maks = 2 * 1024 * 1024; // 2 MB
    if ($file['size'] > $maks) {
        $error = 'Ukuran foto maksimal 2 MB.';
        return false;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $boleh = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $boleh, true)) {
        $error = 'Format foto harus JPG, PNG, atau WEBP.';
        return false;
    }
    $info = @getimagesize($file['tmp_name']);
    $mime_ok = ['image/jpeg', 'image/png', 'image/webp'];
    if ($info === false || !in_array($info['mime'], $mime_ok, true)) {
        $error = 'File yang diunggah bukan gambar yang valid.';
        return false;
    }
    $nama_baru = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $nama_baru)) {
        $error = 'Foto tidak dapat disimpan. Periksa izin folder assets/uploads.';
        return false;
    }
    if ($lama && is_file(UPLOAD_DIR . $lama)) {
        @unlink(UPLOAD_DIR . $lama);
    }
    return $nama_baru;
}

function hapus_foto($nama) {
    if ($nama && is_file(UPLOAD_DIR . $nama)) {
        @unlink(UPLOAD_DIR . $nama);
    }
}

// Tampilan foto produk (atau placeholder inisial)
function tampil_foto($foto, $nama, $kelas = 'foto') {
    if ($foto && is_file(UPLOAD_DIR . $foto)) {
        return '<img class="' . e($kelas) . '" src="' . e(UPLOAD_URL . $foto) . '" alt="' . e($nama) . '" loading="lazy">';
    }
    $inisial = mb_strtoupper(mb_substr($nama, 0, 1));
    return '<div class="' . e($kelas) . ' foto-kosong" aria-hidden="true">' . e($inisial) . '</div>';
}

// Validasi data produk (dipakai form tambah dan ubah)
function validasi_produk($conn, $p) {
    $errors = [];
    if ($p['nama_produk'] === '') $errors[] = 'Nama produk wajib diisi.';
    if (mb_strlen($p['nama_produk']) > 150) $errors[] = 'Nama produk maksimal 150 karakter.';
    if (!is_numeric($p['harga']) || $p['harga'] < 0 || $p['harga'] > 9999999999) $errors[] = 'Harga harus antara 0 dan 9.999.999.999.';
    if ($p['stok'] < 0 || $p['stok'] > 1000000) $errors[] = 'Stok harus antara 0 dan 1.000.000.';
    if (strlen($p['deskripsi']) > 65535) $errors[] = 'Deskripsi terlalu panjang.';

    $cek = $conn->prepare('SELECT id FROM kategori WHERE id = ?');
    $cek->bind_param('i', $p['kategori_id']);
    $cek->execute();
    if ($cek->get_result()->num_rows === 0) $errors[] = 'Pilih kategori yang tersedia.';
    return $errors;
}
