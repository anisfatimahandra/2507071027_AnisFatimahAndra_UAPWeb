<?php
require 'koneksi.php';
cekLogin();

// Ambil data lama berdasarkan id
$id = (int) input($_GET, 'id');
$stmt = $koneksi->prepare('SELECT * FROM peminjaman WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$lama = $stmt->get_result()->fetch_assoc();

if (!$lama) {
    header('Location: index.php');
    exit;
}

$data = [
    'kode_alat' => $lama['kode_alat'], 'nama_alat' => $lama['nama_alat'],
    'kategori' => $lama['kategori'], 'jumlah' => $lama['jumlah'], 'kondisi' => $lama['kondisi'],
    'tanggal_pinjam' => $lama['tanggal_pinjam'], 'jam_pinjam' => $lama['jam_pinjam'],
];
$dipilih = explode(", ", $lama['perlengkapan']);
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($data) as $kolom) {
        $data[$kolom] = input($_POST, $kolom);
    }
    $kiriman = isset($_POST['perlengkapan']) && is_array($_POST['perlengkapan']) ? $_POST['perlengkapan'] : [];
    $dipilih = array_values(array_intersect($daftar_perlengkapan, $kiriman));
    $perlengkapan = implode(", ", $dipilih);
    $pesan = validasiAlat($data);

    if ($pesan === '') {
        $jumlah = (int) $data['jumlah'];
        $stmt = $koneksi->prepare(
            'UPDATE peminjaman SET kode_alat = ?, nama_alat = ?, kategori = ?, jumlah = ?,
             kondisi = ?, perlengkapan = ?, tanggal_pinjam = ?, jam_pinjam = ? WHERE id = ?'
        );
        $stmt->bind_param('sssissssi', $data['kode_alat'], $data['nama_alat'], $data['kategori'], $jumlah,
            $data['kondisi'], $perlengkapan, $data['tanggal_pinjam'], $data['jam_pinjam'], $id);
        $stmt->execute();
        header('Location: index.php?status=edit');
        exit;
    }
}

tampilkanHeader('Edit Peminjaman');
?>
<section class="card">
    <h1>Edit Peminjaman</h1>
    <p>Petugas pencatat: <strong><?= e($_SESSION['nama']) ?></strong></p>

    <?php if ($pesan !== ''): ?>
        <p class="pesan gagal"><?= e($pesan) ?></p>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= $id ?>" class="formulir">
        <input type="hidden" name="petugas" value="<?= e($_SESSION['nama']) ?>">

        <fieldset>
            <legend>Informasi Alat</legend>

            <label for="kode_alat">Kode Alat</label>
            <input type="text" id="kode_alat" name="kode_alat" list="daftar-kode" maxlength="20"
                   value="<?= e($data['kode_alat']) ?>" required>
            <datalist id="daftar-kode">
                <?php foreach ($saran_kode as $kode): ?>
                    <option value="<?= e($kode) ?>"></option>
                <?php endforeach; ?>
            </datalist>

            <label for="nama_alat">Nama Alat</label>
            <input type="text" id="nama_alat" name="nama_alat" maxlength="100"
                   value="<?= e($data['nama_alat']) ?>" required>

            <label for="kategori">Kategori Perangkat</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($daftar_kategori as $item): ?>
                    <option value="<?= e($item) ?>" <?= $data['kategori'] === $item ? 'selected' : '' ?>><?= e($item) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="jumlah">Jumlah Unit</label>
            <input type="number" id="jumlah" name="jumlah" min="1" max="1000"
                   value="<?= e($data['jumlah']) ?>" required>
        </fieldset>

        <fieldset>
            <legend>Kondisi dan Kelengkapan</legend>

            <span>Kondisi Alat</span>
            <div class="pilihan">
                <?php foreach ($daftar_kondisi as $item): ?>
                    <label><input type="radio" name="kondisi" value="<?= e($item) ?>"
                        <?= $data['kondisi'] === $item ? 'checked' : '' ?> required> <?= e($item) ?></label>
                <?php endforeach; ?>
            </div>

            <span>Kelengkapan Tambahan</span>
            <div class="pilihan">
                <?php foreach ($daftar_perlengkapan as $item): ?>
                    <label><input type="checkbox" name="perlengkapan[]" value="<?= e($item) ?>"
                        <?= in_array($item, $dipilih) ? 'checked' : '' ?>> <?= e($item) ?></label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <fieldset>
            <legend>Waktu Peminjaman</legend>

            <label for="tanggal_pinjam">Tanggal Pinjam</label>
            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                   value="<?= e($data['tanggal_pinjam']) ?>" required>

            <label for="jam_pinjam">Jam Pinjam</label>
            <input type="time" id="jam_pinjam" name="jam_pinjam"
                   value="<?= e(substr($data['jam_pinjam'], 0, 5)) ?>" required>
        </fieldset>

        <button type="submit" class="tombol">Simpan Perubahan</button>
        <a href="index.php" class="tombol abu">Batal</a>
    </form>
</section>
<?php
tampilkanFooter();
