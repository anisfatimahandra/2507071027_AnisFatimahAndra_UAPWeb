<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

// Konstanta
define('NAMA_LAB', 'SIM-LAB');
const NAMA_JURUSAN = 'Laboratorium Komputer Jurusan Ilmu Komputer';

// Tipe data array
$daftar_kategori     = ['Proyektor', 'Jaringan', 'Alat Ukur', 'Audio', 'Komputer'];
$daftar_kondisi      = ['Baik', 'Perlu Kalibrasi'];
$daftar_perlengkapan = ['Kabel Power', 'Tas/Case', 'Manual Book'];
$saran_kode          = ['LAB-PRJ-01', 'LAB-RTR-02', 'LAB-LAN-03', 'LAB-MLT-04', 'LAB-AUD-05'];

// Koneksi database (bawaan Laragon/XAMPP: user root tanpa password)
$koneksi = mysqli_connect('localhost', 'root', '', 'db_uap_simlab');
mysqli_set_charset($koneksi, 'utf8mb4');

// Fungsi 1: variable scope GLOBAL
function jumlahKategori()
{
    global $daftar_kategori;
    return count($daftar_kategori);
}

// Fungsi 2: variable scope STATIC (nomor urut tabel)
function nomorUrut()
{
    static $nomor = 0;
    $nomor++;
    return $nomor;
}

// Mencegah XSS saat menampilkan data
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Mengambil input teks dari $_GET / $_POST
function input($sumber, $kunci)
{
    return isset($sumber[$kunci]) && is_string($sumber[$kunci]) ? trim($sumber[$kunci]) : '';
}

// Proteksi halaman
function cekLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: auth.php');
        exit;
    }
}

// Token untuk mengamankan aksi hapus
function token()
{
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['token'];
}

// Validasi data form tambah dan edit
function validasiAlat($data)
{
    global $daftar_kategori, $daftar_kondisi;
    $wajib = ['kode_alat', 'nama_alat', 'kategori', 'jumlah', 'kondisi', 'tanggal_pinjam', 'jam_pinjam'];
    foreach ($wajib as $kolom) {
        if ($data[$kolom] === '') {
            return 'Semua input wajib harus diisi.';
        }
    }
    if (mb_strlen($data['kode_alat']) > 20 || mb_strlen($data['nama_alat']) > 100) {
        return 'Kode alat maksimal 20 karakter dan nama alat maksimal 100 karakter.';
    }
    if (!in_array($data['kategori'], $daftar_kategori) || !in_array($data['kondisi'], $daftar_kondisi)) {
        return 'Kategori atau kondisi tidak valid.';
    }
    if (filter_var($data['jumlah'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000]]) === false) {
        return 'Jumlah harus angka 1 sampai 1000.';
    }
    $tanggal = DateTime::createFromFormat('Y-m-d', $data['tanggal_pinjam']);
    if (!$tanggal || $tanggal->format('Y-m-d') !== $data['tanggal_pinjam']) {
        return 'Format tanggal tidak valid.';
    }
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $data['jam_pinjam'])) {
        return 'Format jam tidak valid.';
    }
    return '';
}

// Bagian atas halaman
function tampilkanHeader($judul)
{
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - <?= NAMA_LAB ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header id="header-utama">
    <div class="merek">
        <img src="assets/logo.svg" alt="Logo <?= NAMA_LAB ?>" width="44" height="44">
        <div>
            <strong><?= NAMA_LAB ?></strong>
            <small><?= NAMA_JURUSAN ?></small>
        </div>
    </div>
    <nav>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="index.php">Data Peminjaman</a>
            <a href="tambah.php">Tambah</a>
            <a href="logout.php" class="tombol-keluar">Logout (<?= e($_SESSION['nama']) ?>)</a>
        <?php else: ?>
            <a href="auth.php">Login</a>
            <a href="auth.php?mode=daftar">Registrasi</a>
        <?php endif; ?>
    </nav>
</header>
<main>
    <?php
}

// Bagian bawah halaman
function tampilkanFooter()
{
    ?>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> <?= NAMA_LAB ?> &middot;
        <a href="https://www.unila.ac.id" target="_blank" rel="noopener">Universitas Lampung</a></p>
</footer>
<script src="script.js"></script>
</body>
</html>
    <?php
}
