<?php
require 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$mode  = input($_GET, 'mode') === 'daftar' ? 'daftar' : 'login';
$pesan = '';
$jenis = 'gagal';
$nama  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = input($_POST, 'nama');
    $email    = input($_POST, 'email');
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if ($mode === 'daftar') {
        if ($nama === '' || $email === '' || $password === '') {
            $pesan = 'Semua input wajib diisi.';
        } elseif (mb_strlen($nama) > 50 || mb_strlen($email) > 100) {
            $pesan = 'Nama maksimal 50 karakter dan email maksimal 100 karakter.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = 'Format email tidak valid.';
        } elseif (strlen($password) < 6) {
            $pesan = 'Password minimal 6 karakter.';
        } else {
            $cek = $koneksi->prepare('SELECT id FROM users WHERE nama = ?');
            $cek->bind_param('s', $nama);
            $cek->execute();

            if ($cek->get_result()->num_rows > 0) {
                $pesan = 'Nama sudah terdaftar, gunakan nama lain.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $koneksi->prepare('INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
                $stmt->bind_param('sss', $nama, $email, $hash);
                $stmt->execute();
                header('Location: auth.php?status=terdaftar');
                exit;
            }
        }
    } else {
        if ($nama === '' || $password === '') {
            $pesan = 'Nama dan password wajib diisi.';
        } elseif (strlen($password) < 6) {
            $pesan = 'Password minimal 6 karakter.';
        } else {
            $stmt = $koneksi->prepare('SELECT id, nama, email, password FROM users WHERE nama = ?');
            $stmt->bind_param('s', $nama);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama']    = $user['nama'];
                $_SESSION['email']   = $user['email'];
                header('Location: dashboard.php');
                exit;
            }
            $pesan = 'Nama atau password salah.';
        }
    }
} elseif (input($_GET, 'status') === 'terdaftar') {
    $pesan = 'Registrasi berhasil, silakan login.';
    $jenis = 'sukses';
}

tampilkanHeader($mode === 'daftar' ? 'Registrasi' : 'Login');
?>
<section class="card kotak-auth">
    <h1><?= $mode === 'daftar' ? 'Registrasi Asisten' : 'Login Asisten' ?></h1>

    <?php if ($pesan !== ''): ?>
        <p class="pesan <?= $jenis ?>"><?= e($pesan) ?></p>
    <?php endif; ?>

    <form method="POST" action="auth.php<?= $mode === 'daftar' ? '?mode=daftar' : '' ?>" class="formulir">
        <fieldset>
            <legend><?= $mode === 'daftar' ? 'Data Akun Baru' : 'Data Login' ?></legend>

            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" maxlength="50" value="<?= e($nama) ?>" required>

            <?php if ($mode === 'daftar'): ?>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="100" value="<?= e($email) ?>" required>
            <?php endif; ?>

            <label for="password">Password (minimal 6 karakter)</label>
            <input type="password" id="password" name="password" minlength="6" required>

            <button type="submit" class="tombol"><?= $mode === 'daftar' ? 'Daftar' : 'Masuk' ?></button>
        </fieldset>
    </form>

    <p class="tengah">
        <?php if ($mode === 'daftar'): ?>
            Sudah punya akun? <a href="auth.php">Login</a>
        <?php else: ?>
            Belum punya akun? <a href="auth.php?mode=daftar">Registrasi</a>
        <?php endif; ?>
    </p>
</section>
<?php
tampilkanFooter();
