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
    <h2 class="spk-title">Edit Perbandingan Kriteria (AHP) - Matriks Input</h2>

    <form action="simpan_edit_perbandingan.php" method="post">
        <table class="spk-table">
            <thead>
                <tr>
                    <th>Kriteria</th>
                    <?php
                    // Ambil semua kriteria
                    $kriteria = [];
                    $query = $conn->query("SELECT id_criteria, criteria FROM criterias");
                    while ($row = $query->fetch_assoc()) {
                        $kriteria[$row['id_criteria']] = $row['criteria'];
                    }

                    foreach ($kriteria as $id => $nama) {
                        echo "<th>" . htmlspecialchars($nama) . "</th>";
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                // Ambil semua perbandingan yang sudah ada
                $perbandingan = [];
                $query = $conn->query("SELECT * FROM ahp_comparisons");
                while ($row = $query->fetch_assoc()) {
                    $key = $row['kriteria_1'] . '-' . $row['kriteria_2'];
                    $perbandingan[$key] = $row['nilai'];
                }

                foreach ($kriteria as $id1 => $nama1) {
                    echo "<tr>";
                    echo "<th>" . htmlspecialchars($nama1) . "</th>";
                    foreach ($kriteria as $id2 => $nama2) {
                        if ($id1 == $id2) {
                            echo "<td><input type='text' class='spk-input' value='1' readonly></td>";
                        } else {
                            $key = "$id1-$id2";
                            $nilai = isset($perbandingan[$key]) ? $perbandingan[$key] : '';
                            echo "<td><input type='text' name='nilai[$id1][$id2]' class='spk-input' value='" . htmlspecialchars($nilai) . "'></td>";
                        }
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            <button type="submit" class="spk-btn">Simpan Perbandingan</button>
        </div>
    </form>
</div>

<?php include 'part/footer.php'; ?>
