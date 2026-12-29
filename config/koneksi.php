<?php
// ===== Konfigurasi database (sesuaikan dengan XAMPP/Laragon Anda) =====
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_umkm_2511102441255';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Koneksi database gagal. Pastikan MySQL aktif, database sudah diimpor, dan config/koneksi.php benar.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// BASE_URL otomatis: mis. "/project-web" bila folder berada di htdocs/project-web
$docroot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
$root    = str_replace('\\', '/', realpath(__DIR__ . '/..'));
define('BASE_URL', rtrim(substr($root, strlen($docroot)), '/'));
define('UPLOAD_DIR', $root . '/assets/uploads/');
define('UPLOAD_URL', BASE_URL . '/assets/uploads/');

require_once __DIR__ . '/../includes/fungsi.php';
