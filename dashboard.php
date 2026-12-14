<?php
require 'koneksi.php';
cekLogin();

$ringkasan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT
    COUNT(*) AS total,
    COALESCE(SUM(jumlah), 0) AS unit,
    COALESCE(SUM(kondisi = 'Perlu Kalibrasi'), 0) AS kalibrasi
    FROM peminjaman"));

tampilkanHeader('Dashboard');
?>
<section>
    <h1>Selamat datang, <?= e($_SESSION['nama']) ?></h1>
    <p>Kelola peminjaman inventaris laboratorium.
        <a href="#tata-tertib">Baca tata tertib peminjaman</a></p>
</section>

<section class="statistik">
    <article class="card kartu-stat">
        <span class="badge">Aktif</span>
        <h3>Total Peminjaman</h3>
        <p class="angka"><?= e($ringkasan['total']) ?></p>
    </article>
    <article class="card kartu-stat">
        <span class="badge">Unit</span>
        <h3>Unit Dipinjam</h3>
        <p class="angka"><?= e($ringkasan['unit']) ?></p>
    </article>
    <article class="card kartu-stat">
        <span class="badge peringatan">Cek</span>
        <h3>Perlu Kalibrasi</h3>
        <p class="angka"><?= e($ringkasan['kalibrasi']) ?></p>
    </article>
    <article class="card kartu-stat">
        <span class="badge">Info</span>
        <h3>Kategori Alat</h3>
        <p class="angka"><?= jumlahKategori() ?></p>
    </article>
</section>

<section class="card">
    <h2>Jadwal Piket Asisten Laboratorium</h2>
    <div class="bungkus-tabel">
        <table class="tabel-jadwal">
            <thead>
                <tr>
                    <th rowspan="2">Hari</th>
                    <th colspan="2">Sesi Piket</th>
                    <th rowspan="2">Penanggung Jawab</th>
                </tr>
                <tr>
                    <th>Sesi Pagi</th>
                    <th>Sesi Siang</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Senin - Rabu</td>
                    <td>08:00 - 11:30 WIB</td>
                    <td>13:00 - 16:00 WIB</td>
                    <td>Asisten Divisi Jaringan</td>
                </tr>
                <tr>
                    <td>Kamis - Jumat</td>
                    <td>08:00 - 11:00 WIB</td>
                    <td>13:30 - 16:00 WIB</td>
                    <td>Asisten Divisi Pemrograman</td>
                </tr>
                <tr>
                    <td colspan="4">Catatan: Peminjaman di luar jam operasional wajib izin Kepala Lab</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<div class="dua-kolom">
    <section id="tata-tertib" class="card kotak-tertib">
        <h2>Tata Tertib Peminjaman</h2>
        <ol>
            <li>Login menggunakan akun asisten laboratorium.</li>
            <li>Catat kode, nama, dan jumlah alat yang dipinjam.</li>
            <li>Periksa kondisi dan kelengkapan alat bersama peminjam.</li>
            <li>Kembalikan alat sesuai jadwal dalam keadaan baik.</li>
        </ol>
    </section>

    <aside class="card kotak-kategori">
        <h2>Kategori Alat</h2>
        <ul>
            <?php foreach ($daftar_kategori as $kategori): ?>
                <li><?= e($kategori) ?></li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <p class="bersihkan">Informasi lebih lanjut:
        <a href="https://www.unila.ac.id" target="_blank" rel="noopener">www.unila.ac.id</a></p>
</div>
<?php
tampilkanFooter();
