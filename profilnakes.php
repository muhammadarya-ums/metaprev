<?php
session_start();

// Proteksi session
if (!isset($_SESSION['kode_nakes'])) {
    header("Location: loginnakes.html");
    exit;
}

// Matikan cache di semua level
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: no-store");
header("Cache-Control: no-store, no-cache, must-revalidate, proxy-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "metaprev");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$kode_nakes = $_SESSION['kode_nakes'];
$sql = "SELECT * FROM biodata_nakes WHERE kode_nakes = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("s", $kode_nakes);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Profil Nakes</title>
  <link rel="stylesheet" href="css/profil nakes.css" />
</head>
<body>
  <header class="header-area">
    <div class="header-content">
      <div class="search-container">
        <div class="header-body-gradient"></div>
        <span class="search-icon">🔍</span>
        <input type="text" id="searchPasien" placeholder="Cari nama pasien..." onkeypress="cariPasien(event)" />
      </div>
      <h1 class="header-title">Metabolic Prevention</h1>
    </div>
  </header>

<section class="tengah">
  <div class="form-container">
    <div class="form-row">
      <form class="form half-width">
        <h2>Biodata Nakes</h2>
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" disabled>
        </div>

        <div class="form-group">
          <label>Tempat, Tanggal Lahir</label>
          <input type="text" value="<?= htmlspecialchars($data['tempat_lahir'] . ', ' . $data['tanggal_lahir']) ?>" disabled>
        </div>

        <div class="form-group">
          <label>Alamat</label>
          <input type="text" value="<?= htmlspecialchars($data['alamat']) ?>" disabled>
        </div>

        <div class="form-group">
          <label>Nomor HP</label>
          <input type="text" value="<?= htmlspecialchars($data['nomorhp']) ?>" disabled>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="text" value="<?= htmlspecialchars($data['email']) ?>" disabled>
        </div>

        <div class="form-group">
          <label>NIRA</label>
          <input type="text" value="<?= htmlspecialchars($data['nira']) ?>" disabled>
        </div>

        <h2>Pola Makan</h2>
<canvas id="polamakan" width="300" height="300"></canvas>
      </form>

      <form class="form half-width" action="uploadfoto.php" method="post" enctype="multipart/form-data">
  <h2>Foto Nakes</h2>
  <div class="foto-nakes">
    <img src="<?= $data['foto'] ? 'img/' . htmlspecialchars($data['foto']) : 'img/default.jpg' ?>" height="250px">
  </div>

  <div class="form-group">
    <input type="file" name="foto" accept="image/*" required>
  </div>
  <button type="submit" class="btn">Upload Foto</button>

  <a href="daftar.html" class="btn">Daftar Pasien</a>
  <a href="logout.php" class="btn" style="background:red;">Logout</a>

  <h2>Persentase Sindrom</h2>
<canvas id="nakesChart" width="300" height="300"></canvas>

</form>

    </div>
  </div>
</section>

<footer>
  <p>&copy; 2023 Tes Kepribadian. Semua hak dilindungi.</p>
</footer>

<script>
function cariPasien(event) {
  if (event.key === "Enter") {
    const nama = document.getElementById("searchPasien").value.trim();
    if (nama) {
      window.location.href = `index.html?nama=${encodeURIComponent(nama)}`;
    }
  }
}

// Kalau halaman dibuka via tombol Back, langsung redirect ke login
  window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
      window.location.replace("loginnakes.html");
    }
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

// Persentase Sindrom Metabolik
<script>
fetch('statistika.php')
  .then(res => res.json())
  .then(data => {
    const persentase = data.persentase;
    const ctx = document.getElementById('nakesChart').getContext('2d');
    new Chart(ctx, {
      type: 'pie',
      data: {
        labels: Object.keys(persentase),
        datasets: [{
          data: Object.values(persentase),
          backgroundColor: ['#3366cc', '#dc3912', '#ff9900'],
          borderColor: '#fff',
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'right' } }
      }
    });
  });

fetch('statistika_pola.php')
  .then(res => res.json())
  .then(data => {
    const persentase = data.persentase;
    const ctx2 = document.getElementById('polamakan').getContext('2d');
    new Chart(ctx2, {
      type: 'pie',
      data: {
        labels: Object.keys(persentase),
        datasets: [{
          data: Object.values(persentase),
          backgroundColor: ['#3366cc', '#dc3912'],
          borderColor: '#fff',
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'right' } }
      }
    });
  });
  </script>
</body>
</html>
