<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "metaprev");

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data dari form
$kode_pasien   = $_POST['kode_pasien'];
$nama_lengkap  = $_POST['nama_lengkap'];
$gender        = $_POST['gender'];
$tempat_lahir  = $_POST['tempat_lahir'];

// Konversi tanggal lahir dari dd-mm-yyyy ke yyyy-mm-dd (format MySQL)
if (!empty($_POST['tanggal_lahir'])) {
    $tanggal_input = DateTime::createFromFormat('d-m-Y', $_POST['tanggal_lahir']);
    $tanggal_lahir = $tanggal_input ? $tanggal_input->format('Y-m-d') : NULL;
} else {
    $tanggal_lahir = NULL;
}

$alamat   = $_POST['alamat'];
$nomorhp  = $_POST['nomorhp'];
$email    = $_POST['email'];
$password = $_POST['password'];

// Upload foto (opsional)
$foto = NULL;
if (!empty($_FILES['foto']['name'])) {
    $target_dir = "uploads/";
    $foto = basename($_FILES["foto"]["name"]);
    $target_file = $target_dir . $foto;
    move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file);
}

// Siapkan query
$sql = "INSERT INTO pasien 
(kode_pasien, nama_lengkap, gender, tempat_lahir, tanggal_lahir, alamat, nomorhp, email, password, foto) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $koneksi->prepare($sql);
$stmt->bind_param(
    "ssssssssss",
    $kode_pasien,
    $nama_lengkap,
    $gender,
    $tempat_lahir,
    $tanggal_lahir,
    $alamat,
    $nomorhp,
    $email,
    $password,
    $foto
);

// Jalankan query
if ($stmt->execute()) {
    // Jika berhasil, arahkan ke profilnakes.php
    header("Location: profilnakes.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}


// Tutup koneksi
$stmt->close();
$koneksi->close();
?>
