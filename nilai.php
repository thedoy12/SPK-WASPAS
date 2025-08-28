<?php
include 'part/header.php';
include 'koneksi.php';
?>

<div class="spk-container spk-penilaian">
    <h2 class="spk-title">Penilaian Alternatif terhadap Kriteria</h2>

    <form method="post" action="" class="spk-form-penilaian">
        <div class="spk-table-wrapper">
            <table class="spk-table-penilaian">
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        <?php
                        $kriteria = $conn->query("SELECT * FROM waspas_criterias");
                        $kriteriaArray = [];
                        while ($k = $kriteria->fetch_assoc()) {
                            $kriteriaArray[] = $k;
                            echo "<th>{$k['criteria']}</th>";
                        }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $alternatif = $conn->query("SELECT * FROM waspas_alternatives");
                    while ($a = $alternatif->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td class='spk-cell-alternatif'>{$a['name']}</td>";

                        foreach ($kriteriaArray as $k) {
                            $subs = $conn->query("SELECT * FROM waspas_subcriterias WHERE id_kriteria = '{$k['id_criteria']}' ORDER BY nilai DESC");

                            $cek = $conn->query("SELECT value FROM waspas_evaluations WHERE id_alternative = '{$a['id_alternative']}' AND id_criteria = '{$k['id_criteria']}'");
                            $selectedValue = ($cek->num_rows > 0) ? $cek->fetch_assoc()['value'] : '';

                            echo "<td>
                                <select name='nilai[{$a['id_alternative']}][{$k['id_criteria']}]' class='spk-select-penilaian' required>
                                    <option value=''>-- Pilih --</option>";
                                    while ($s = $subs->fetch_assoc()) {
                                        $selected = ($s['value'] == $selectedValue) ? 'selected' : '';
                                        echo "<option value='{$s['value']}' $selected>{$s['name']} ({$s['value']})</option>";
                                    }
                                echo "</select>
                            </td>";
                        }

                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="aksi-wrapper">
            <div class="aksi-btn-group">
                <button type="submit" name="simpan" class="aksi-btn aksi-btn-primary">Simpan Nilai</button>
            </div>
            <div class="aksi-btn-group">
                <button type="submit" name="hapus" class="aksi-btn aksi-btn-danger" onclick="return confirm('Yakin ingin menghapus semua penilaian?')">Hapus Semua Penilaian</button>
                <a href="perhitungan.php" class="aksi-btn aksi-btn-success">Hitung Sekarang</a>
            </div>
        </div>

        <?php
        // Hapus semua data
        if (isset($_POST['hapus'])) {
            $conn->query("DELETE FROM waspas_evaluations");
            echo "<script>alert('Semua penilaian berhasil dihapus.'); window.location.href='nilai.php';</script>";
        }

        // Simpan penilaian
        if (isset($_POST['simpan'])) {
            $nilai = $_POST['nilai'];
            foreach ($nilai as $id_alternative => $nilai_kriteria) {
                foreach ($nilai_kriteria as $id_criteria => $value) {
                    $cek = $conn->query("SELECT * FROM waspas_evaluations WHERE id_alternative = '$id_alternative' AND id_criteria = '$id_criteria'");
                    if ($cek->num_rows > 0) {
                        $conn->query("UPDATE waspas_evaluations SET value = '$value' WHERE id_alternative = '$id_alternative' AND id_criteria = '$id_criteria'");
                    } else {
                        $conn->query("INSERT INTO waspas_evaluations (id_alternative, id_criteria, value) VALUES ('$id_alternative', '$id_criteria', '$value')");
                    }
                }
            }

            echo "<script>alert('Penilaian berhasil disimpan.'); window.location.href='nilai.php';</script>";
        }
        ?>
    </form>

    <!-- Tabel Data yang Sudah Disimpan -->
    <div class="spk-table-wrapper">
        <h3 class="spk-subtitle">Data Penilaian Tersimpan</h3>
        <table class="spk-table-penilaian">
            <thead>
                <tr>
                    <th>Alternatif</th>
                    <?php foreach ($kriteriaArray as $k) {
                        echo "<th>{$k['criteria']}</th>";
                    } ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $alternatif = $conn->query("SELECT * FROM waspas_alternatives");
                while ($a = $alternatif->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td class='spk-cell-alternatif'>{$a['name']}</td>";

                    foreach ($kriteriaArray as $k) {
                        $cek = $conn->query("SELECT value FROM waspas_evaluations WHERE id_alternative = '{$a['id_alternative']}' AND id_criteria = '{$k['id_criteria']}'");
                        $val = ($cek->num_rows > 0) ? $cek->fetch_assoc()['value'] : '-';
                        echo "<td><span class='spk-td-readonly'>{$val}</span></td>";
                    }

                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'part/footer.php'; ?>
