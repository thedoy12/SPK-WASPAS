<?php
include 'koneksi.php';

// Ambil data alternatif
$alternatives = [];
$result = mysqli_query($conn, "SELECT * FROM waspas_alternatives");
while ($row = mysqli_fetch_assoc($result)) {
    $alternatives[$row['id_alternative']] = $row['name'];
}

// Ambil data kriteria
$criterias = [];
$weights = [];
$attributes = [];
$result = mysqli_query($conn, "SELECT * FROM waspas_criterias");
while ($row = mysqli_fetch_assoc($result)) {
    $criterias[$row['id_criteria']] = $row['criteria'];
    $weights[$row['id_criteria']] = $row['weight'];
    $attributes[$row['id_criteria']] = $row['attribute'];
}

// Ambil data evaluasi
$matrix = [];
$result = mysqli_query($conn, "SELECT * FROM waspas_evaluations");
while ($row = mysqli_fetch_assoc($result)) {
    $matrix[$row['id_alternative']][$row['id_criteria']] = $row['value'];
}

// Normalisasi
$normalized = [];
foreach ($criterias as $id_kriteria => $_) {
    $values = [];
    foreach ($alternatives as $id_alternative => $_) {
        $values[] = $matrix[$id_alternative][$id_kriteria];
    }

    foreach ($alternatives as $id_alternative => $_) {
        if ($attributes[$id_kriteria] === 'benefit') {
            $normalized[$id_alternative][$id_kriteria] = $matrix[$id_alternative][$id_kriteria] / max($values);
        } else {
            $normalized[$id_alternative][$id_kriteria] = min($values) / $matrix[$id_alternative][$id_kriteria];
        }
    }
}

// Hitung Q1, Q2, Final Score
$results = [];
foreach ($alternatives as $id_alternative => $name) {
    $q1 = 0;
    $q2 = 1;
    foreach ($criterias as $id_kriteria => $_) {
        $q1 += $normalized[$id_alternative][$id_kriteria] * $weights[$id_kriteria];
        $q2 *= pow($normalized[$id_alternative][$id_kriteria], $weights[$id_kriteria]);
    }
    $final = 0.5 * $q1 + 0.5 * $q2;
    $results[] = [
        'id' => $id_alternative,
        'name' => $name,
        'q1' => $q1,
        'q2' => $q2,
        'final' => $final
    ];
}

// Urutkan berdasarkan final score (ranking)
usort($results, function($a, $b) {
    return $b['final'] <=> $a['final'];
});

// Tanggal hari ini
$date = date('Y-m-d');

// TABEL Q1 & Q2
echo "<h2>Nilai Q1 dan Q2</h2>";
echo "<table border='1' cellpadding='8'>";
echo "<tr>
    <th>Nama Alternatif</th>
    <th>Q1</th>
    <th>Q2</th>
</tr>";
foreach ($results as $row) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>" . round($row['q1'], 6) . "</td>
        <td>" . round($row['q2'], 6) . "</td>
    </tr>";
}
echo "</table><br>";

// TABEL RANKING
echo "<h2>Hasil Ranking</h2>";
echo "<table border='1' cellpadding='8'>";
echo "<tr>
    <th>Ranking</th>
    <th>Nama Alternatif</th>
    <th>Final Score</th>
    <th>Tanggal</th>
</tr>";
$rank = 1;
foreach ($results as $row) {
    echo "<tr>
        <td>{$rank}</td>
        <td>{$row['name']}</td>
        <td>" . round($row['final'], 6) . "</td>
        <td>{$date}</td>
    </tr>";
    $rank++;
}
echo "</table>";
?>
