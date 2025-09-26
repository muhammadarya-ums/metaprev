<?php
session_start();
header('Content-Type: application/json');

// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "metaprev");
if ($koneksi->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Koneksi DB gagal: ' . $koneksi->connect_error]);
    exit;
}

// Debug: lihat semua data POST dan SESSION (Hapus di produksi)
$debug = [
    'POST' => $_POST,
    'SESSION' => $_SESSION
];

// Pastikan nakes login
if (!isset($_SESSION['kode_nakes'])) {
    echo json_encode(['success' => false, 'error' => 'Anda belum login sebagai tenaga kesehatan.', 'debug' => $debug]);
    exit;
}

// Ambil data dari form
$kode_pasien  = $_POST['kode_pasien'] ?? null;
$kode_nakes   = $_SESSION['kode_nakes'] ?? null;

$lingkar      = floatval($_POST['lkPinggang'] ?? 0);
$gula         = floatval($_POST['gulaDarah'] ?? 0);
$sistolik     = floatval($_POST['tekananSistolik'] ?? 0);
$diastolik    = floatval($_POST['tekananDiastolik'] ?? 0);
$trigliserida = floatval($_POST['trigliserida'] ?? 0);
$hdl          = floatval($_POST['kolestrol'] ?? 0);
$riwayat      = $_POST['riwayatpenyakit'] ?? '';
$gaya         = $_POST['gayahidup'] ?? '';
$tinggi       = floatval($_POST['tinggibadan'] ?? 0);
$berat        = floatval($_POST['beratbadan'] ?? 0);
$polamakan    = $_POST['polamakan'] ?? '';
$tanggal      = date("Y-m-d");

// Validasi wajib isi
if (!$kode_pasien || !$kode_nakes) {
    echo json_encode(['success' => false, 'error' => 'Kode pasien atau nakes tidak tersedia.', 'debug' => $debug]);
    exit;
}

// === 1. Panggil model Machine Learning (dummy contoh pakai Python/REST API) ===
// Misalnya kita panggil python service di http://localhost:5000/predict
$hasil_diagnosa = $_POST['hasil_prediksi'] ?? "Pra-Sindrom Metabolik";
 // <-- ganti ini dengan hasil dari model ML

// === 2. Simpan ke database ===
$stmt = $koneksi->prepare("
    INSERT INTO rekam_medis (
        kode_pasien, kode_nakes, tanggal_input,
        lingkar_perut, gula_darah_puasa, tekanan_sistolik, tekanan_diastolik,
        trigliserida, hdl_kolesterol, riwayat_penyakit, gaya_hidup,
        tinggi_badan, berat_badan, hasil_diagnosa, pola_makan
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "sssddddddssddss",
    $kode_pasien, $kode_nakes, $tanggal,
    $lingkar, $gula, $sistolik, $diastolik,
    $trigliserida, $hdl, $riwayat, $gaya,
    $tinggi, $berat, $hasil_diagnosa, $polamakan
);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'rekam_medis' => [
            'lingkar_perut' => $lingkar,
            'gula_darah_puasa' => $gula,
            'tekanan_sistolik' => $sistolik,
            'tekanan_diastolik' => $diastolik,
            'trigliserida' => $trigliserida,
            'hdl_kolesterol' => $hdl,
            'riwayat_penyakit' => $riwayat,
            'gaya_hidup' => $gaya,
            'tinggi_badan' => $tinggi,
            'berat_badan' => $berat,
            'hasil_diagnosa' => $hasil_diagnosa,
            'pola_makan' => $polamakan,
            'tanggal_input' => $tanggal
        ],
        'debug' => $debug
    ]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error, 'debug' => $debug]);
}

$stmt->close();
$koneksi->close();
?>
