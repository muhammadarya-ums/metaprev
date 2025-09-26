<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "metaprev";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die(json_encode(["error" => "Koneksi gagal: " . mysqli_connect_error()]));
}

$nama = $_GET['nama'] ?? '';

if (!$nama) {
    echo json_encode(["error" => "Nama tidak boleh kosong"]);
    exit;
}

// Cari pasien
$query = "SELECT * FROM pasien WHERE nama_lengkap LIKE '%$nama%' LIMIT 1";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $pasien = mysqli_fetch_assoc($result);

    // ✅ Tambahkan field foto_url (misal foto disimpan di folder uploads/)
    if (!empty($pasien['foto'])) {
        $pasien['foto_url'] = "uploads/" . $pasien['foto'];
    } else {
        $pasien['foto_url'] = "uploads/default.png"; // fallback
    }

    echo json_encode($pasien);
} else {
    echo json_encode(["error" => "Pasien tidak ditemukan"]);
}
?>
