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
?>

<div class="spk-container">
    <h2 class="spk-title">Tambah Perbandingan Kriteria (AHP) - Matriks Input</h2>

    <form action="simpan_perbandingan.php" method="post">
        <table class="spk-table" border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Kriteria</th>
                    <?php
                    $kriteria = [];
                    $query = $conn->query("SELECT id_criteria, criteria FROM criterias ORDER BY id_criteria ASC");
                    while ($row = $query->fetch_assoc()) {
                        $kriteria[] = $row;
                        echo "<th>".htmlspecialchars($row['criteria'])."</th>";
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($kriteria as $i => $k1) {
                    echo "<tr>";
                    echo "<th>".htmlspecialchars($k1['criteria'])."</th>";
                    foreach ($kriteria as $j => $k2) {
                        if ($i == $j) {
                            // Jika perbandingan kriteria dengan dirinya sendiri, auto 1
                            echo "<td><input type='text' name='nilai[".$k1['id_criteria']."][".$k2['id_criteria']."]' value='1' readonly class='spk-input' style='background:#eee;text-align:center;'></td>";
                        } else {
                            echo "<td><input type='number' step='any' min='0.0001' name='nilai[".$k1['id_criteria']."][".$k2['id_criteria']."]' class='spk-input' required></td>";
                        }
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <div style="margin-top:20px;">
            <button type="submit" class="spk-btn">Simpan Perbandingan</button>
        </div>
    </form>

    <br><hr><br>

    <h3>Petunjuk Pengisian</h3>
    <ul>
        <li>Isi angka sesuai tingkat kepentingan antar kriteria (contoh: Harga vs Merek = 2).</li>
        <li>Jika kriteria di kolom lebih penting, masukkan pecahan (misal 1/2 = 0.5).</li>
        <li>Diagonal (kriteria dibanding dirinya sendiri) otomatis 1.</li>
    </ul>

</div>

<?php include 'part/footer.php'; ?>
