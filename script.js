// Konfirmasi sebelum menghapus data
document.querySelectorAll('.tombol-hapus').forEach(function (tombol) {
    tombol.addEventListener('click', function (event) {
        if (!confirm('Yakin ingin menghapus data ini?')) {
            event.preventDefault();
        }
    });
});
