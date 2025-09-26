<?php
session_start();

// Koneksi database
$koneksi = new mysqli("localhost", "root", "", "metaprev");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil input dari form
$nama = $_POST['nama_lengkap'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($nama) || empty($password)) {
    echo "<script>alert('Nama dan password wajib diisi'); window.location.href='loginnakes.html';</script>";
    exit;
}

// Cari user di tabel biodata_nakes
$sql = "SELECT * FROM biodata_nakes WHERE nama_lengkap = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("s", $nama);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    // Jika password belum di-hash
    if ($user['password'] === $password) {
        $_SESSION['kode_nakes'] = $user['kode_nakes'];
        $_SESSION['nama_nakes'] = $user['nama_lengkap'];
        header("Location: profilnakes.php");
        exit;
    }
}

echo "<script>alert('Nama atau password salah!'); window.location.href='loginnakes.html';</script>";
exit;
                  