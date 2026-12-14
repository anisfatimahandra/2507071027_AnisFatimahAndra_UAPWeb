<?php
require 'koneksi.php';
cekLogin();

$cari     = input($_GET, 'cari');
$kategori = input($_GET, 'kategori');
$kondisi  = input($_GET, 'kondisi');

// Pencarian dan filter (bonus). String kosong berarti tidak difilter.
$kata = '%' . $cari . '%';
$stmt = $koneksi->prepare(
    "SELECT * FROM peminjaman
     WHERE (kode_alat LIKE ? OR nama_alat LIKE ? OR kategori LIKE ?)
       AND (? = '' OR kategori = ?)
       AND (? = '' OR kondisi = ?)
     ORDER BY id"
);
$stmt->bind_param('sssssss', $kata, $kata, $kata, $kategori, $kategori, $kondisi, $kondisi);
$stmt->execute();
$hasil = $stmt->get_result();

$daftar_status = [
    'tambah' => 'Data berhasil ditambahkan.',
    'edit'   => 'Data berhasil diperbarui.',
    'hapus'  => 'Data berhasil dihapus.',
];
$status = input($_GET, 'status');

tampilkanHeader('Data Peminjaman');
?>
<section class="card">
    <h1>Data Peminjaman</h1>

    <?php if (isset($daftar_status[$status])): ?>
        <p class="pesan sukses"><?= $daftar_status[$status] ?></p>
    <?php endif; ?>

    <form method="GET" action="index.php" class="form-cari">
        <fieldset>
            <legend>Pencarian dan Filter</legend>
            <input type="search" name="cari" placeholder="Cari kode, nama, atau kategori" value="<?= e($cari) ?>">
            <select name="kategori">
                <option value="">Semua Kategori</option>
                <?php foreach ($daftar_kategori as $item): ?>
                    <option value="<?= e($item) ?>" <?= $kategori === $item ? 'selected' : '' ?>><?= e($item) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="kondisi">
                <option value="">Semua Kondisi</option>
                <?php foreach ($daftar_kondisi as $item): ?>
                    <option value="<?= e($item) ?>" <?= $kondisi === $item ? 'selected' : '' ?>><?= e($item) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="tombol">Cari</button>
            <a href="index.php" class="tombol abu">Reset</a>
        </fieldset>
    </form>

    <p><a href="tambah.php" class="tombol">+ Tambah Peminjaman</a></p>

    <div class="bungkus-tabel">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th>No</th><th>Kode</th><th>Nama Alat</th><th>Kategori</th><th>Jumlah</th>
                    <th>Kondisi</th><th>Kelengkapan</th><th>Tanggal</th><th>Jam</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($baris = mysqli_fetch_assoc($hasil)): ?>
                    <tr>
                        <td><?= nomorUrut() ?></td>
                        <td><?= e($baris['kode_alat']) ?></td>
                        <td><?= e($baris['nama_alat']) ?></td>
                        <td><?= e($baris['kategori']) ?></td>
                        <td><?= e($baris['jumlah']) ?></td>
                        <td><?= e($baris['kondisi']) ?></td>
                        <td><?= e($baris['perlengkapan'] ?: '-') ?></td>
                        <td><?= e(date('d-m-Y', strtotime($baris['tanggal_pinjam']))) ?></td>
                        <td><?= e(substr($baris['jam_pinjam'], 0, 5)) ?></td>
                        <td class="aksi">
                            <a href="edit.php?id=<?= (int) $baris['id'] ?>" class="tombol kecil">Edit</a>
                            <a href="hapus.php?id=<?= (int) $baris['id'] ?>&amp;token=<?= token() ?>"
                               class="tombol kecil merah tombol-hapus">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($hasil->num_rows === 0): ?>
                    <tr><td colspan="10" class="tengah">Data tidak ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
tampilkanFooter();
