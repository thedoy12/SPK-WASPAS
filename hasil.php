<?php
include 'part/header.php';
include 'cek_login.php';
include 'koneksi.php';
?>

<div class="spk-container spk-perhitungan">
    <h2 class="spk-title">Hasil Perhitungan Metode WASPAS</h2>

    <div class="spk-section">
        <h3 class="spk-subtitle">Perhitungan dan Ranking Alternatif</h3>
        <div class="spk-card-perhitungan">
            <?php include 'proses_waspas.php'; ?>

            <a href="export_pdf.php" target="_blank" class="spk-download-button">📄 Unduh Hasil PDF</a>
        </div>
    </div>
</div>

<style>
.spk-download-button {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 20px;
    background-color: #007bff;
    color: #fff;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
}
.spk-download-button:hover {
    background-color: #0056b3;
}
</style>

<?php include 'part/footer.php'; ?>
