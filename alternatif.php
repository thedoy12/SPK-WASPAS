<?php
include 'part/header.php';
include 'cek_login.php';
include 'koneksi.php'; ?>

<div class="spk-container spk-alternatif-page">
    <h2 class="spk-title">Data Alternatif</h2>
    
    <div class="spk-action">
        <a class="spk-btn spk-btn-alternatif" href="tambah_alternatif.php">+ Tambah Alternatif</a>
    </div>
    
    <div class="spk-table-wrapper">
        <table class="spk-table spk-table-alternatif">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Alternatif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = $conn->query("SELECT * FROM waspas_alternatives");
                $no = 1;
                while ($row = $query->fetch_assoc()) {
                    echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['name']}</td>
                        <td>
                            <div class='spk-action-buttons'>
                                <a class='spk-link spk-btn-edit' href='edit_alternatif.php?id={$row['id_alternative']}'>Edit</a>
                                <span class='spk-separator'>|</span>
                                <a class='spk-link spk-btn-delete' href='hapus_alternatif.php?id={$row['id_alternative']}' onclick=\"return confirm('Yakin ingin menghapus?')\">Hapus</a>
                            </div>
                        </td>
                    </tr>";
                    $no++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'part/footer.php'; ?>
