<?php include 'part/header.php';
include 'koneksi.php'; ?>

<div class="spk-dashboard">
    <h1 class="spk-dashboard-title">Dashboard</h1>

    <div class="spk-welcome-message" style="background-color: #d4edda; padding: 15px; border-radius: 8px; margin-top: 10px; color: #155724;">
        Selamat datang !!!
    </div>

    <div class="spk-dashboard-cards" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
        <a href="kriteria.php" class="spk-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #00bcd4; text-decoration: none; color: #333;">
            <strong>Data Kriteria (4)</strong>
        </a>
        <a href="subkriteria.php" class="spk-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #757575; text-decoration: none; color: #333;">
            <strong>Data Sub Kriteria</strong>
        </a>
        <a href="alternatif.php" class="spk-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #f44336; text-decoration: none; color: #333;">
            <strong>Data Alternatif (9)</strong>
        </a>
        <a href="nilai.php" class="spk-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #673ab7; text-decoration: none; color: #333;">
            <strong>Data Nilai</strong>
        </a>
        <a href="hasil.php" class="spk-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #ffb300; text-decoration: none; color: #333;">
            <strong>Data Hasil Akhir (9)</strong>
        </a>
    </div>
</div>

<?php include 'part/footer.php'; ?>
