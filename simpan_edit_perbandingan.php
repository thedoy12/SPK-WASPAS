<?php
include 'koneksi.php';

// Ambil semua input
$nilai = $_POST['nilai'];

// Loop semua input
foreach ($nilai as $key => $val) {
    // Cek format key harus ada tanda '-'
    if (strpos($key, '-') === false) {
        continue; // Skip jika tidak valid
    }

    list($id1, $id2) = explode('-', $key);

    // Pastikan $val bukan array
    if (is_array($val)) {
        $val = reset($val); // Ambil nilai pertama
    }

    // Pastikan val berupa string/angka
    $val = trim($val);

    // Konversi pecahan ke desimal
    if (strpos($val, '/') !== false) {
        $parts = explode('/', $val);
        if (count($parts) == 2 && is_numeric($parts[0]) && is_numeric($parts[1]) && $parts[1] != 0) {
            $val = round($parts[0] / $parts[1], 8); // pembulatan 8 angka di belakang koma
        } else {
            $val = 0.000001; // kalau pecahan tidak valid
        }
    }

    // Pastikan nilai angka float positif
    $val = (float)$val;
    if ($val <= 0) {
        $val = 0.000001; // minimal nilai supaya tidak error
    }

    // Escape input
    $id1 = $conn->real_escape_string($id1);
    $id2 = $conn->real_escape_string($id2);

    // Cek apakah id1 dan id2 ada di tabel criterias
    $cek1 = $conn->query("SELECT id_criteria FROM criterias WHERE id_criteria = '$id1'");
    $cek2 = $conn->query("SELECT id_criteria FROM criterias WHERE id_criteria = '$id2'");

    if ($cek1->num_rows == 0 || $cek2->num_rows == 0) {
        continue; // Skip jika salah satu id tidak ditemukan
    }

    // Simpan nilai
    $conn->query("REPLACE INTO ahp_comparisons (kriteria_1, kriteria_2, nilai) VALUES ('$id1', '$id2', '$val')");
}

echo "<script>alert('Data perbandingan berhasil disimpan!'); window.location='kriteria.php';</script>";
?>
