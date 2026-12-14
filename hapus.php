<?php
require 'koneksi.php';
cekLogin();

$id = (int) input($_GET, 'id');

// Konfirmasi dilakukan di script.js, token memastikan link berasal dari aplikasi ini
if ($id > 0 && hash_equals(token(), input($_GET, 'token'))) {
    $stmt = $koneksi->prepare('DELETE FROM peminjaman WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: index.php?status=hapus');
    exit;
}

header('Location: index.php');
exit;
