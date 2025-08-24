<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website BPSB-TPH Kalsel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <style>
    /* Reset default styling */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
    }

    /* Hero Section */
    .hero {
      background-color: #00796b;
      padding: 80px 20px;
      margin-top: 60px; /* Untuk memberi ruang di bawah navbar yang fixed */
    }

    .hero h2 {
      font-size: 48px;
      font-weight: bold;
    }

    .hero p {
      font-size: 20px;
      font-weight: 300;
    }

    /* Card Styles */
    .card {
      border: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .card-title {
      font-size: 22px;
      font-weight: 600;
    }

    .card-text {
      font-size: 16px;
      color: #555;
    }

    /* Visi dan Misi */
    .visi-misi {
      background-color: #f4f4f4;
      padding: 40px 20px;
      text-align: center;
    }

    .visi-misi h3 {
      font-size: 28px;
      font-weight: 600;
      margin-bottom: 20px;
    }

    .visi-misi p {
      font-size: 18px;
      font-weight: 300;
      margin-bottom: 10px;
    }

    /* Footer */
    footer {
      background-color: #00695c;
      color: white;
    }

    /* Navbar Fixed */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background-color: #ffffff;
      z-index: 1000;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .navbar h1 {
      font-size: 24px;
    }

    .nav ul {
      list-style: none;
    }

    .nav ul li {
      display: inline;
      margin-left: 20px;
    }

    .nav ul li a {
      text-decoration: none;
      color: #000;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .nav ul li a:hover {
      color: #00796b;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <header class="navbar text-white">
    <div class="container d-flex justify-content-between align-items-center py-3">
      <h1>
        <img src="img/logo.png" alt="BPSB-TPH Kalsel Logo" class="logo" height="50">
      </h1>
      <nav>
        <ul class="nav">
          <li class="nav-item"><a href="/" class="nav-link text-black">Beranda</a></li>
          <li class="nav-item"><a href="/pendaftaran" class="nav-link text-black" target="_blank">Daftar Online</a></li>
          <li class="nav-item"><a href="/admin/login" class="nav-link text-black" target="_blank">Login</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero text-center text-white py-5">
    <div class="container">
      <h2>Selamat datang di BPSB-TPH Kalimantan Selatan</h2>
      <p class="lead">Menjamin kualitas benih untuk pertanian yang lebih baik dengan sistem yang transparan dan efisien.</p>
    </div>
  </section>

  <!-- Visi dan Misi -->
  <section class="visi-misi">
    <div class="container">
      <h3>Visi dan Misi</h3>
      <p><strong>Visi: <br></strong> Menjadi lembaga yang unggul dalam sertifikasi benih tanaman pangan dan hortikultura untuk mendukung ketahanan pangan yang berkelanjutan.</p>
      <p><strong>Misi: <br></strong> 1. Melaksanakan sertifikasi benih yang sesuai dengan standar nasional. <br> 2. Meningkatkan kualitas benih untuk mendukung pertanian yang berkelanjutan. <br> 3. Membangun sistem pengawasan benih yang transparan dan efisien.</p>
    </div>
  </section>

  <!-- Services Section -->
  <section class="content py-5">
    <div class="container text-center">
      <h3>Layanan Kami</h3>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card shadow-lg border-light rounded" data-bs-toggle="tooltip" data-bs-placement="top" title="Sertifikasi benih tanaman pangan dan hortikultura">
            <div class="card-body">
              <i class="fas fa-seedling fa-3x mb-3"></i>
              <h5 class="card-title">Sertifikasi Benih</h5>
              <p class="card-text">Proses sertifikasi benih untuk memastikan kualitas dan kesesuaian dengan standar yang berlaku.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-lg border-light rounded" data-bs-toggle="tooltip" data-bs-placement="top" title="Inspeksi lapangan untuk memeriksa kualitas benih">
            <div class="card-body">
              <i class="fas fa-search fa-3x mb-3"></i>
              <h5 class="card-title">Inspeksi Lapangan</h5>
              <p class="card-text">Kegiatan inspeksi lapangan untuk memastikan kualitas benih yang akan disertifikasi.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-lg border-light rounded" data-bs-toggle="tooltip" data-bs-placement="top" title="Pengujian benih untuk memastikan kualitas dan kecocokan dengan standar">
            <div class="card-body">
              <i class="fas fa-flask fa-3x mb-3"></i>
              <h5 class="card-title">Pengujian Benih</h5>
              <p class="card-text">Pengujian benih untuk memastikan daya kecambah, kadar air, dan kemurnian benih.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-primary text-white text-center py-3">
    <p>&copy; 2025 BPSB-TPH Kalimantan Selatan. Semua hak dilindungi.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
  </script>
</body>
</html>
