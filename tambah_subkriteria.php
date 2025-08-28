<?php
include 'part/header.php';
include 'cek_login.php';
include 'koneksi.php';

// Ambil semua data kriteria untuk dropdown
$kriteriaQuery = $conn->query("SELECT id_criteria, criteria FROM waspas_criterias");
?>

<div class="spk-container">
    <h2 class="spk-title">Tambah Subkriteria</h2>

    <form action="" method="post" class="spk-form">
        <div class="spk-form-group">
            <label for="id_kriteria">Kriteria</label>
            <select name="id_kriteria" required>
                <option value="">-- Pilih Kriteria --</option>
                <?php while ($kriteria = $kriteriaQuery->fetch_assoc()) : ?>
                    <option value="<?= $kriteria['id_criteria']; ?>">
                        <?= htmlspecialchars($kriteria['criteria']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="spk-form-group">
            <label for="nama">Nama Subkriteria</label>
            <input type="text" name="nama" required>
        </div>

        <div class="spk-form-group">
            <label for="nilai">Nilai</label>
            <input type="number" name="nilai" step="0.01" required>
        </div>

        <button type="submit" name="tambah" class="spk-btn">Tambah Subkriteria</button>
        <a href="subkriteria.php" class="spk-btn-cancel">Batal</a>
    </form>
</div>

<?php
// Proses penambahan subkriteria
if (isset($_POST['tambah'])) {
    $id_kriteria = $_POST['id_kriteria'];
    $nama = $_POST['nama'];
    $nilai = $_POST['nilai'];

    $stmt = $conn->prepare("INSERT INTO waspas_subcriterias (id_kriteria, nama, nilai) VALUES (?, ?, ?)");
    $stmt->bind_param("isd", $id_kriteria, $nama, $nilai);
    $stmt->execute();

    if ($stmt) {
        echo "<script>alert('Subkriteria berhasil ditambahkan'); window.location='subkriteria.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan subkriteria');</script>";
    }
}
?>

<?php include 'part/footer.php'; ?>
