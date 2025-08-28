<?php
include 'part/header.php';
include 'cek_login.php';
include 'koneksi.php';

// Ambil data alternatif
$query = $conn->query("SELECT * FROM waspas_alternatives");
?>

<div class="spk-container spk-alternatif-page">
    <h2 class="spk-title">Data Alternatif</h2>

    <div class="spk-action">
        <a class="spk-btn spk-btn-danger" href="?hapus_semua=true" onclick="return confirm('Apakah Anda yakin ingin menghapus SEMUA alternatif?')">Hapus Semua Alternatif</a>
    </div>
<br>
    <div class="spk-table-wrapper">
        <table class="spk-table spk-table-alternatif">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Alternatif</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = $query->fetch_assoc()) {
                    echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['name']}</td>
                    </tr>";
                    $no++;
                }

                // Jika tombol hapus semua ditekan
                if (isset($_GET['hapus_semua'])) {
                    // Hapus data yang berelasi
                    $conn->query("DELETE FROM waspas_evaluations");
                    $conn->query("DELETE FROM waspas_results");
                    $conn->query("DELETE FROM waspas_laporan");

                    // Hapus data alternatif
                    $conn->query("DELETE FROM waspas_alternatives");

                    echo "<script>
                        alert('Semua alternatif berhasil dihapus.');
                        window.location.href = 'alternatif.php';
                    </script>";
                }
                ?>
            </tbody>
        </table>
    </div>
    
</div>

<?php include 'part/footer.php'; ?>
