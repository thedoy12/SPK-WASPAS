<?php
include 'cek_login.php';
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus subkriteria dari database
    $stmt = $conn->prepare("DELETE FROM waspas_subcriterias WHERE id_sub_kriteria = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<script>alert('Subkriteria berhasil dihapus'); window.location='subkriteria.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus subkriteria'); window.location='subkriteria.php';</script>";
    }
} else {
    echo "<script>alert('ID subkriteria tidak ditemukan'); window.location='subkriteria.php';</script>";
}
?>
