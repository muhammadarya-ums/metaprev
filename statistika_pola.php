<?php
$koneksi = new mysqli("localhost", "root", "", "metaprev");
if ($koneksi->connect_error) {
    echo json_encode(['error' => 'Koneksi gagal: ' . $koneksi->connect_error]);
    exit;
}

$sql = "SELECT pola_makan, COUNT(*) as total 
        FROM rekam_medis 
        GROUP BY pola_makan";
$res = $koneksi->query($sql);

$data = [];
$totalAll = 0;

while ($row = $res->fetch_assoc()) {
    $label = $row['pola_makan'] ?? '';

    if (!$label || trim($label) === '') {
        $label = 'Tidak Sehat';
    }

    if (stripos($label, 'sehat') !== false) {
        $label = 'Sehat';
    } elseif (stripos($label, 'tidak') !== false) {
        $label = 'Tidak';
    }

    if (!isset($data[$label])) {
        $data[$label] = 0;
    }

    $data[$label] += (int)$row['total'];
    $totalAll += $row['total'];
}

// Hitung persentase
$persen = [];
foreach ($data as $label => $count) {
    $persen[$label] = round(($count / $totalAll) * 100, 1);
}

echo json_encode([
    'total' => $totalAll,
    'persentase' => $persen
]);
