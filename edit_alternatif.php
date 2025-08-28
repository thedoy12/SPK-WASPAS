<?php
include 'part/header.php';
include 'cek_login.php';
include 'koneksi.php';

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Ambil data alternatif berdasarkan ID
    $query = $conn->query("SELECT * FROM alternatives WHERE id_alternative = $id");
    $data = $query->fetch_assoc();

    if (!$data) {
        echo "<p>Alternatif tidak ditemukan!</p>";
        include 'part/footer.php';
        exit();
    }
} else {
    echo "<p>ID Alternatif tidak ditemukan!</p>";
    include 'part/footer.php';
    exit();
}

// Proses update jika form disubmit
if (isset($_POST['submit'])) {
    $nama = $conn->real_escape_string($_POST['name']);

    $update = $conn->query("UPDATE alternatives SET name = '$nama' WHERE id_alternative = $id");

    if ($update) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='alternatif.php';</script>";
    } else {
        echo "<p>Gagal mengupdate data!</p>";
    }
}
?>

<div class="spk-container spk-edit">
    <h2 class="spk-title">Edit Alternatif</h2>

    <form method="POST" class="spk-form">
        <div class="spk-form-group">
            <label>Nama Alternatif</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($data['name']); ?>" required class="spk-input">
        </div>
        <div class="spk-form-group">
            <button type="submit" name="submit" class="spk-btn">Simpan Perubahan</button>
            <a href="alternatif.php" class="spk-btn spk-btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include 'part/footer.php'; ?>
