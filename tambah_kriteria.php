<?php 
include 'part/header.php';
include 'cek_login.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin') {
    echo "<script>
        alert('Anda tidak memiliki akses ke halaman ini!');
        window.location.href = 'index.php';
    </script>";
    exit;
}

// Proses tambah kriteria
if (isset($_POST['submit'])) {
    $criteria = trim($_POST['criteria']);
    $description = trim($_POST['description']);
    $attribute = $_POST['attribute'];

    if ($criteria == '' || $attribute == '') {
        echo "<script>alert('Nama kriteria dan atribut wajib diisi!');</script>";
    } else {
        // Insert ke tabel waspas_criterias
        $stmt = $conn->prepare("INSERT INTO waspas_criterias (criteria, description, attribute, weight) VALUES (?, ?, ?, 0)");
        $stmt->bind_param("sss", $criteria, $description, $attribute);
        $insert = $stmt->execute();

        if ($insert) {
            echo "<script>alert('Kriteria berhasil ditambahkan'); window.location='kriteria.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan kriteria');</script>";
        }
    }
}
?>

<div class="spk-container">
    <h2 class="spk-title">Tambah Kriteria</h2>

    <form method="post" class="spk-form">
        <div class="spk-form-group">
            <label for="criteria">Nama Kriteria</label>
            <input type="text" name="criteria" id="criteria" class="spk-input" required>
        </div>

        <div class="spk-form-group">
            <label for="description">Deskripsi</label>
            <textarea name="description" id="description" rows="4" class="spk-input"></textarea>
        </div>

        <div class="spk-form-group">
            <label for="attribute">Atribut</label>
            <select name="attribute" id="attribute" class="spk-input" required>
                <option value="">-- Pilih Atribut --</option>
                <option value="benefit">Benefit</option>
                <option value="cost">Cost</option>
            </select>
        </div>

        <div class="spk-form-group">
            <button type="submit" name="submit" class="spk-btn">Simpan</button>
            <a style="text-align: center" href="kriteria.php" class="spk-btn-cancel">Batal</a>
        </div>
    </form>
</div>

<?php include 'part/footer.php'; ?>
