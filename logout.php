<?php
session_start();

// Cek tipe user sebelum session dihapus
$isNakes  = isset($_SESSION['kode_nakes']);
$isPasien = isset($_SESSION['kode_pasien']);

// Hapus semua session
session_unset();
session_destroy();

// Redirect sesuai tipe user
if ($isNakes) {
    header("Location: loginnakes.html");
} elseif ($isPasien) {
    header("Location: loginpasien.html");
} else {
    header("Location: index.html");
}
exit;
?>
