<?php
require 'Dompdf/vendor/autoload.php';
use Dompdf\Dompdf;

include 'koneksi.php';

$query = "SELECT a.name, r.q1_score, r.q2_score, r.final_score
          FROM waspas_results r
          JOIN waspas_alternatives a ON a.id_alternative = r.id_alternative
          ORDER BY r.final_score DESC";

$result = mysqli_query($conn, $query);

$html = '<h2 style="text-align:center;">Laporan Hasil Perhitungan WASPAS</h2>';
$html .= '<table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Alternatif</th>
                    <th>Q1 Score</th>
                    <th>Q2 Score</th>
                    <th>Final Score</th>
                </tr>
            </thead>
            <tbody>';

$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    $html .= '<tr>
                <td>' . $no++ . '</td>
                <td>' . $row['name'] . '</td>
                <td>' . number_format($row['q1_score'], 6) . '</td>
                <td>' . number_format($row['q2_score'], 6) . '</td>
                <td>' . number_format($row['final_score'], 6) . '</td>
              </tr>';
}

$html .= '</tbody></table>';

// Inisialisasi Dompdf
$dompdf = new Dompdf();
$dompdf->loadHtml($html);

// Ukuran dan orientasi kertas
$dompdf->setPaper('A4', 'portrait');

// Render PDF
$dompdf->render();

// Output PDF ke browser
$dompdf->stream("hasil_waspas.pdf", ["Attachment" => false]);
exit;
