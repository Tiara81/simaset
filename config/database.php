<?php
// Tampilkan error mysqli sebagai exception
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Sesuaikan jika nama folder/DB berbeda
define('BASE_URL', '/simaset/');

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'simaset';

try {
    $koneksi = new mysqli($host, $user, $pass, $db);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Koneksi database gagal. Periksa pengaturan di config/database.php');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Escape output HTML (cegah XSS)
function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header('Location: ' . BASE_URL . $url);
    exit;
}

// Notifikasi (ditampilkan SweetAlert2 di footer)
function set_flash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function get_flash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Simpan input lama supaya form tidak kosong saat validasi gagal
function set_old($data)
{
    $_SESSION['old'] = $data;
}

function old($kunci, $default = '')
{
    return $_SESSION['old'][$kunci] ?? $default;
}

function clear_old()
{
    unset($_SESSION['old']);
}

// Huruf awal setiap kata menjadi kapital, sisanya kecil
function kapital_nama($teks)
{
    $teks = preg_replace('/\s+/u', ' ', trim($teks));
    $teks = mb_strtolower($teks, 'UTF-8');
    return preg_replace_callback('/(^|\s)(\p{L})/u', function ($m) {
        return $m[1] . mb_strtoupper($m[2], 'UTF-8');
    }, $teks);
}