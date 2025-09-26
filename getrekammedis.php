<?php
header('Content-Type: application/json');

$koneksi = new mysqli("localhost", "root", "", "metaprev");
if ($koneksi->connect_error) {
    die(json_encode([]));
}

$kode_pasien = $_GET['kode_pasien'] ?? '';

$sql = "SELECT rm.*, n.nama_lengkap AS nama_petugas 
        FROM rekam_medis rm
        LEFT JOIN biodata_nakes n ON rm.kode_nakes = n.kode_nakes
        WHERE rm.kode_pasien = ?
        ORDER BY rm.tanggal_input DESC";

$stmt = $koneksi->prepare($sql);
$stmt->bind_param("s", $kode_pasien);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    // Mapping rekomendasi berdasarkan status
    $rekomendasi = "";
    switch ($row['hasil_diagnosa']) {
        case "Bebas Sindrom Metabolik":
            $rekomendasi = "Pertahankan pola hidup sehat.";
            break;
        case "Pra Sindrom Metabolik":
            $rekomendasi = "Hindari konsumsi tinggi gula dan garam.";
            break;
        case "Sindrom Metabolik":
            $rekomendasi = "Segera konsultasi ke dokter untuk pemeriksaan lebih lanjut.";
            break;
    }
    $row['hasil_diagnosa'] .= ", " . $rekomendasi;

    $data[] = $row;
}

echo json_encode($data);
