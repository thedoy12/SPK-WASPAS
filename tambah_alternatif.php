<?php 
include 'part/header.php';
include 'cek_login.php';
include 'koneksi.php'; 
?>

<div class="spk-container spk-form-alternatif">
    <h2 class="spk-title">Tambah Alternatif</h2>
    <form class="spk-form" method="post" action="">
        <label class="spk-label">Nama Alternatif</label>
        <input class="spk-input" type="text" name="name" required>

        <button style="margin-top: 10px;" class="spk-btn" type="submit" name="simpan">Simpan</button>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $name = $conn->real_escape_string($_POST['name']); // untuk keamanan dari SQL injection
        $query = $conn->query("INSERT INTO waspas_alternatives (name) VALUES ('$name')");
        if ($query) {
            echo "<p class='spk-success'>Berhasil menambahkan alternatif.</p>";
        } else {
            echo "<p class='spk-error'>Gagal menambahkan alternatif. Error: " .  "</p>";
        }
    }
    ?>
</div>

<?php include 'part/footer.php'; ?>
