<?php
include 'koneksi.php';

// Cek apakah ada ID yang dikirimkan lewat URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // pastikan ID aman

    // Hapus data terkait terlebih dahulu untuk menjaga integritas data
    $conn->query("DELETE FROM waspas_evaluations WHERE id_alternative = $id");
    $conn->query("DELETE FROM waspas_results WHERE id_alternative = $id");
    $conn->query("DELETE FROM waspas_laporan WHERE id_alternative = $id");

    // Hapus dari tabel alternatif
    $hapus = $conn->query("DELETE FROM waspas_alternatives WHERE id_alternative = $id");

    if ($hapus) {
        echo "<script>
            alert('Alternatif berhasil dihapus.');
            window.location.href = 'alternatif.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus alternatif.');
            window.location.href = 'alternatif.php';
        </script>";
    }
} else {
    // Kalau tidak ada ID, langsung balik ke halaman alternatif
    header('Location: alternatif.php');
    exit();
}
?>
