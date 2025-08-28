<?php
include 'part/header.php';
include 'cek_login.php';
include 'koneksi.php';
?>

<div class="spk-container">
    <h2 class="spk-title">Data Kriteria</h2>

    <div style="margin-bottom: 20px;">
        <a href="tambah_kriteria.php" class="spk-btn">+ Tambah Kriteria</a>
    </div>

    <!-- Tabel Data Kriteria -->
    <table class="spk-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kriteria</th>
                <th>Deskripsi</th>
                <th>Atribut</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = $conn->query("SELECT id_criteria, criteria, description, attribute FROM waspas_criterias");

            while ($row = $query->fetch_assoc()) {
                echo "<tr>
                        <td>" . $no++ . "</td>
                        <td>" . htmlspecialchars($row['criteria']) . "</td>
                        <td>" . nl2br(htmlspecialchars($row['description'])) . "</td>
                        <td>" . htmlspecialchars($row['attribute']) . "</td>
                        <td>
                            <a href='edit_kriteria.php?id=" . $row['id_criteria'] . "' class='spk-btn-edit'>Edit</a> 
                            <a href='hapus_kriteria.php?id=" . $row['id_criteria'] . "' class='spk-btn-delete' onclick=\"return confirm('Yakin mau hapus kriteria ini?');\">Hapus</a>
                        </td>
                    </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'part/footer.php'; ?>
