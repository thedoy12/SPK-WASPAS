<?php
include 'part/header.php';
include 'cek_login.php';
include 'koneksi.php';

// Ambil ID subkriteria dari parameter GET
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data subkriteria berdasarkan ID
$query = $conn->prepare("SELECT * FROM waspas_subcriterias WHERE id_sub_kriteria = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location='subkriteria.php';</script>";
    exit;
}

// Ambil semua kriteria untuk dropdown
$kriteriaQuery = $conn->query("SELECT id_criteria, criteria FROM waspas_criterias");
?>

<div class="spk-container">
    <h2 class="spk-title">Edit Subkriteria</h2>

    <form action="" method="post" class="spk-form">
        <input type="hidden" name="id_sub_kriteria" value="<?= $data['id_sub_kriteria']; ?>">

        <div class="spk-form-group">
            <label for="id_kriteria">Kriteria</label>
            <select name="id_kriteria" required>
                <?php while ($kriteria = $kriteriaQuery->fetch_assoc()) : ?>
                    <option value="<?= $kriteria['id_criteria']; ?>" <?= $kriteria['id_criteria'] == $data['id_kriteria'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($kriteria['criteria']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="spk-form-group">
            <label for="nama">Nama Subkriteria</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
        </div>

        <div class="spk-form-group">
            <label for="nilai">Nilai</label>
            <input type="number" step="0.01" name="nilai" value="<?= htmlspecialchars($data['nilai']); ?>" required>
        </div>

        <button type="submit" name="update" class="spk-btn">Simpan Perubahan</button>
        <a href="subkriteria.php" class="spk-btn-cancel">Batal</a>
    </form>
</div>

<?php
// Proses update jika form disubmit
if (isset($_POST['update'])) {
    $id_kriteria = $_POST['id_kriteria'];
    $nama = $_POST['nama'];
    $nilai = $_POST['nilai'];

    $update = $conn->prepare("UPDATE waspas_subcriterias SET id_kriteria=?, nama=?, nilai=? WHERE id_sub_kriteria=?");
    $update->bind_param("isdi", $id_kriteria, $nama, $nilai, $id);
    $update->execute();

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui'); window.location='subkriteria.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}
?>

<?php include 'part/footer.php'; ?>
