<?php
include 'part/header.php';
include 'cek_login.php';
include 'koneksi.php';
?>

<div class="spk-container">
    <h2 class="spk-title">Data Subkriteria</h2>

    <div style="margin-bottom: 20px;">
        <a href="tambah_subkriteria.php" class="spk-btn">+ Tambah Subkriteria</a>
    </div>

    <!-- Tabel Data Subkriteria -->
    <table class="spk-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kriteria</th>
                <th>Nama Subkriteria</th>
                <th>Nilai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = $conn->query("SELECT sc.id_sub_kriteria, sc.nama, sc.nilai, c.criteria 
                                   FROM waspas_subcriterias sc
                                   JOIN waspas_criterias c ON sc.id_kriteria = c.id_criteria");

            while ($row = $query->fetch_assoc()) {
                echo "<tr>
                        <td>" . $no++ . "</td>
                        <td>" . htmlspecialchars($row['criteria']) . "</td>
                        <td>" . htmlspecialchars($row['nama']) . "</td>
                        <td>" . htmlspecialchars($row['nilai']) . "</td>
                        <td>
                            <a href='edit_subkriteria.php?id=" . $row['id_sub_kriteria'] . "' class='spk-btn-edit'>Edit</a> 
                            <a href='hapus_subkriteria.php?id=" . $row['id_sub_kriteria'] . "' class='spk-btn-delete' onclick=\"return confirm('Yakin mau hapus subkriteria ini?');\">Hapus</a>
                        </td>
                    </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'part/footer.php'; ?>
