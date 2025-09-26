<?php
$koneksi = new mysqli("localhost", "root", "", "metaprev");
if ($koneksi->connect_error) {
    echo json_encode(['error' => 'Koneksi gagal: ' . $koneksi->connect_error]);
    exit;
}

$sql = "SELECT hasil_diagnosa, COUNT(*) as total 
        FROM rekam_medis 
        GROUP BY hasil_diagnosa";
$res = $koneksi->query($sql);

$data = [];
$totalAll = 0;

while ($row = $res->fetch_assoc()) {
    $label = $row['hasil_diagnosa'] ?? ''; 

    // Kalau kosong/null → kasih default
    if (!$label || trim($label) === '') {
        $label = 'Belum Ada Diagnosa';
    }

    // Normalisasi label
    if (stripos($label, 'pra') !== false) {
        $label = 'Pra-Sindrom Metabolik';
    } elseif (stripos($label, 'bebas') !== false) {
        $label = 'Bebas';
    } elseif (stripos($label, 'sindrom') !== false) {
        $label = 'Sindrom Metabolik';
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

// Kirim ke frontend
echo json_encode([
    'total' => $totalAll,
    'persentase' => $persen
]);

