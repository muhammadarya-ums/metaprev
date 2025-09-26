<?php
session_start();
if (!isset($_SESSION['kode_pasien'])) {
    header("Location: loginpasien.html");
    exit;
}

$koneksi = new mysqli("localhost", "root", "", "metaprev");
$kode = $_SESSION['kode_pasien'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
    $foto = $_FILES['foto'];

    // Validasi sederhana
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        die("Format file tidak didukung. Hanya jpg, jpeg, png, gif.");
    }

    // Nama unik agar tidak bentrok
    $namaBaru = "pasien_" . $kode . "_" . time() . "." . $ext;
    $tujuan = "img/" . $namaBaru;

    if (move_uploaded_file($foto['tmp_name'], $tujuan)) {
        // Simpan ke database
        $koneksi->query("UPDATE pasien SET foto = '$namaBaru' WHERE kode_pasien = '$kode'");
        header("Location: dashboardpasien.php"); // kembali ke halaman dashboard
        exit;
    } else {
        die("Gagal upload foto.");
    }
}
?>
