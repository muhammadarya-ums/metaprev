<?php
session_start();

// cek login
if (!isset($_SESSION['kode_nakes'])) {
    header("Location: loginnakes.html");
    exit;
}

$kode_nakes = $_SESSION['kode_nakes'];

// koneksi DB
$koneksi = new mysqli("localhost", "root", "", "metaprev");

// folder penyimpanan
$targetDir = "img/";
$fileName = $kode_nakes . "_" . time() . "." . strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
$targetFilePath = $targetDir . $fileName;

$allowTypes = array("jpg","jpeg","png","gif");
$fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

if (in_array($fileType, $allowTypes)) {
    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFilePath)) {
        // update DB
        $stmt = $koneksi->prepare("UPDATE biodata_nakes SET foto = ? WHERE kode_nakes = ?");
        $stmt->bind_param("ss", $fileName, $kode_nakes);
        $stmt->execute();

        header("Location: profilnakes.php");
        exit;
    } else {
        echo "❌ Gagal upload file.";
    }
} else {
    echo "❌ Format file tidak diizinkan (hanya JPG, PNG, GIF).";
}
