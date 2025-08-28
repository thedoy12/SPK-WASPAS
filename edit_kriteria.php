<?php
include 'part/header.php';
include 'cek_login.php';
include 'koneksi.php';

// Ambil ID kriteria dari parameter GET
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data kriteria berdasarkan ID
$query = $conn->prepare("SELECT * FROM waspas_criterias WHERE id_criteria = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location='kriteria.php';</script>";
    exit;
}
?>

<div class="spk-container">
    <h2 class="spk-title">Edit Kriteria</h2>

    <form action="" method="post" class="spk-form">
        <input type="hidden" name="id_criteria" value="<?= $data['id_criteria']; ?>">

        <div class="spk-form-group">
            <label for="criteria">Nama Kriteria</label>
            <input type="text" name="criteria" value="<?= htmlspecialchars($data['criteria']); ?>" required>
        </div>

        <div class="spk-form-group">
            <label for="description">Deskripsi</label>
            <textarea name="description" rows="4"><?= htmlspecialchars($data['description']); ?></textarea>
        </div>

        <div class="spk-form-group">
            <label for="weight">Bobot</label>
            <input type="number" step="0.01" name="weight" value="<?= htmlspecialchars($data['weight']); ?>" required>
        </div>

        <div class="spk-form-group">
            <label for="attribute">Atribut</label>
            <select name="attribute" required>
                <option value="benefit" <?= $data['attribute'] == 'benefit' ? 'selected' : ''; ?>>Benefit</option>
                <option value="cost" <?= $data['attribute'] == 'cost' ? 'selected' : ''; ?>>Cost</option>
            </select>
        </div>

        <button type="submit" name="update" class="spk-btn">Simpan Perubahan</button>
        <a href="kriteria.php" class="spk-btn-cancel">Batal</a>
    </form>
</div>

<?php
// Proses update jika form disubmit
if (isset($_POST['update'])) {
    $criteria = $_POST['criteria'];
    $description = $_POST['description'];
    $weight = $_POST['weight'];
    $attribute = $_POST['attribute'];

    $update = $conn->prepare("UPDATE waspas_criterias SET criteria=?, description=?, weight=?, attribute=? WHERE id_criteria=?");
    $update->bind_param("ssdsi", $criteria, $description, $weight, $attribute, $id);
    $update->execute();

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui'); window.location='kriteria.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}
?>

<?php include 'part/footer.php'; ?>
