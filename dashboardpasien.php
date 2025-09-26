<?php
session_start();
if (!isset($_SESSION['kode_pasien'])) {
  header("Location: loginpasien.html");
  exit;
}

$koneksi = new mysqli("localhost", "root", "", "metaprev");
$kode = $_SESSION['kode_pasien'];
$result = $koneksi->query("SELECT * FROM pasien WHERE kode_pasien = '$kode'");
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Diagnosa Sindrom Metabolik</title>
  <link rel="stylesheet" href="css/dashboardpasien.css" />
</head>
<body>
  <header class="header-area">
    <div class="header-content">
      <div class="search-container">
        <div class="header-body-gradient"></div>
        <span class="search-icon">🔍</span>
        <input type="text" placeholder="website pkm keperawatan">
      </div>
      <h1 class="header-title">Metabolic Prevention</h1>
    </div>
  </header>

  <section class="tengah">
    <div class="form-container">
      <div class="form-row">
        <form class="form half-width">
          <h2>Biodata Pasien</h2>

          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" id="namalengkap" value="<?= $data['nama_lengkap'] ?>" disabled>
          </div>

          <div class="form-group">
            <label>Tempat, Tanggal Lahir</label>
            <input type="text" id="ttl" value="<?= $data['tempat_lahir'] . ', ' . $data['tanggal_lahir'] ?>" disabled>
          </div>

          <div class="form-group">
            <label>Gender</label>
            <input type="text" id="gender" value="<?= $data['gender'] ?>" disabled>
          </div>

          <div class="form-group">
            <label>Alamat</label>
            <input type="text" id="alamat" value="<?= $data['alamat'] ?>" disabled>
          </div>

          <div class="form-group">
            <label>Nomor HP</label>
            <input type="text" id="nomorhp" value="<?= $data['nomorhp'] ?>" disabled>
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="text" id="email" value="<?= $data['email'] ?>" disabled>
          </div>
        </form>

        <form class="form half-width" action="uploadfotopasien.php" method="post" enctype="multipart/form-data">
  <h2>Foto Pasien</h2>
  <div class="foto-pasien">
    <img src="<?= $data['foto'] ? 'img/' . htmlspecialchars($data['foto']) : 'img/default.jpg' ?>" height="250px">
  </div>
  
  <div class="form-group">
    <input type="file" name="foto" accept="image/*" required>
  </div>
  <button type="submit" class="btn">Upload Foto</button>
  <a href="logout.php" class="btn" style="background:red;">Logout</a>
      </div>
    </div>
  </section>

  <section class="tengah">
    <form class="form full-width" id="rekamMedikForm">
      <h2>Rekam Medik</h2>
      <table id="tabelRekamMedik">
        <thead>
          <tr>
            <th>Edukasi</th>
            <th>Nilai</th>
            <th>Tanggal</th>
            <th>Petugas</th>
          </tr>
        </thead>
        <tbody>
          <!-- Hasil akan ditambahkan di sini oleh JS -->
        </tbody>
      </table>
    </form>
  </section>

  <footer>
    <p>&copy; 2023 Tes Kepribadian. Semua hak dilindungi.</p>
  </footer>

  <script>
  // Ambil rekam medis berdasarkan session kode_pasien
  fetch('getrekammedis.php?kode_pasien=<?= $data['kode_pasien'] ?>')
    .then(res => res.json())
    .then(data => {
      const tbody = document.querySelector('#tabelRekamMedik tbody');
      tbody.innerHTML = '';

      if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4">Belum ada data rekam medis</td></tr>';
        return;
      }

      data.forEach(row => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>Pemeriksaan</td>
          <td>
            Lingkar: ${row.lingkar_perut} cm<br>
            Gula: ${row.gula_darah_puasa} mg/dl<br>
            Tekanan: ${row.tekanan_sistolik}/${row.tekanan_diastolik} mmHg<br>
            Trigliserida: ${row.trigliserida} mg/dl<br>
            HDL: ${row.hdl_kolesterol} mg/dl<br>
            BB/TB: ${row.berat_badan} kg / ${row.tinggi_badan} cm<br>
            Riwayat: ${row.riwayat_penyakit}<br>
            Gaya Hidup: ${row.gaya_hidup}
          </td>
          <td>${row.tanggal_input}</td>
          <td>${row.nama_petugas || '-'}</td>
        `;
        tbody.appendChild(tr);
      });
    })
    .catch(err => {
      console.error('Gagal ambil rekam medis:', err);
    });
</script>

</body>
</html>
