<?php
session_start();

// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "metaprev");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data dari form
$nama = $_POST['nama'];        // ✅ sesuai dengan name="nama" di HTML
$password = $_POST['password'];

// Cek user berdasarkan nama_lengkap
$sql = "SELECT * FROM pasien WHERE nama_lengkap = ?";
$stmt       = $koneksi->prepare($sql);
$stmt->bind_param("s", $nama);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if ($user['password'] === $password) {
        $_SESSION['kode_pasien'] = $user['kode_pasien'];
        $_SESSION['nama_pasien'] = $user['nama_lengkap'];
        header("Location: dashboardpasien.php");
        exit;
    }
}

// Jika gagal login
echo "<script>
alert('Nama atau password salah!');
window.location.href = 'loginpasien.html';
</script>";
exit;
?>
