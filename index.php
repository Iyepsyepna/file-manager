<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to dashboard if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. BUMI WIRALODRA INDRAMAYU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Custom Styles for Homepage */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/images/company-building.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
            text-align: center;
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #0d6efd;
        }
        
        .team-member img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #f8f9fa;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .login-btn {
            font-size: 1.2rem;
            padding: 12px 30px;
            font-weight: bold;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
            transition: all 0.3s ease;
        }
        
        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.4);
        }
        
        .benefit-card {
            transition: transform 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .benefit-card:hover {
            transform: translateY(-10px);
        }
        
        .gallery-img {
            border-radius: 10px;
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        
        .gallery-img:hover {
            transform: scale(1.03);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-building me-2"></i>
                <strong>PT. BUMI WIRALODRA INDRAMAYU</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#vision">Visi & Misi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#team">Direksi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#benefits">Keunggulan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Galeri</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a href="login.php" class="btn btn-outline-light login-btn">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">PT. BUMI WIRALODRA INDRAMAYU</h1>
            <p class="lead mb-5">Memberikan solusi terbaik untuk kebutuhan bisnis Anda sejak 2019</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="#contact" class="btn btn-primary btn-lg px-4 py-2">
                    <i class="fas fa-phone-alt me-2"></i>Hubungi Kami
                </a>
                <a href="login.php" class="btn btn-success btn-lg px-4 py-2 login-btn">
                    <i class="fas fa-sign-in-alt me-2"></i>Login Karyawan
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-4">Tentang Perusahaan Kami</h2>
                    <p class="lead">PT. BUMI WIRALODRA INDRAMAYU adalah perusahaan terkemuka di bidang pelayanan kepada warga indramayu yang telah beroperasi sejak tahun 2019.</p>
                    <p>Kami berkomitmen untuk memberikan produk/layanan berkualitas tinggi kepada pelanggan kami dengan mengutamakan integritas, inovasi, dan kepuasan pelanggan.</p>
                    <p>Dengan tim yang berpengalaman dan dedikasi tinggi, kami terus berkembang dan menjadi pilihan utama bagi banyak klien ternama di Indonesia.</p>
                    <div class="d-flex mt-4">
                        <div class="me-4 text-center">
                            <h3 class="fw-bold text-primary">6+</h3>
                            <p>Tahun Pengalaman</p>
                        </div>
                        <div class="me-4 text-center">
                            <h3 class="fw-bold text-primary">60+</h3>
                            <p>Karyawan</p>
                        </div>
                        <div class="text-center">
                            <h3 class="fw-bold text-primary">500+</h3>
                            <p>Klien Puas</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="assets/images/foto kantor.png" alt="Kantor Kami" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Section -->
    <section id="vision" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Visi & Misi Perusahaan</h2>
                <p class="lead text-muted">Pedoman kami dalam menjalankan bisnis</p>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-primary">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-eye feature-icon"></i>
                            <h3 class="card-title">Visi</h3>
                            <p class="card-text">Menjadi perusahaan terdepan di bidang pelayanan publik di kabupaten Indramayu yang memberikan solusi inovatif dan berkelanjutan bagi pelanggan di seluruh Indonesia.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-primary">
                        <div class="card-body p-4">
                            <i class="fas fa-bullseye feature-icon"></i>
                            <h3 class="card-title text-center">Misi</h3>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item border-0"><i class="fas fa-check-circle text-primary me-2"></i> Memberikan produk/layanan berkualitas tinggi</li>
                                <li class="list-group-item border-0"><i class="fas fa-check-circle text-primary me-2"></i> Mengembangkan solusi inovatif untuk kebutuhan pelanggan</li>
                                <li class="list-group-item border-0"><i class="fas fa-check-circle text-primary me-2"></i> Menciptakan lingkungan kerja yang mendukung pertumbuhan karyawan</li>
                                <li class="list-group-item border-0"><i class="fas fa-check-circle text-primary me-2"></i> Berkontribusi positif bagi masyarakat dan lingkungan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="team" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Jajaran Direksi</h2>
                <p class="lead text-muted">Tim profesional yang memimpin perusahaan</p>
            </div>
            
            <div class="row justify-content-center">
                <!-- Director 1 -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 text-center border-0 shadow-sm">
                        <div class="card-body py-4">
                            <div class="team-member mx-auto mb-3">
                                <img src="assets/images/du.jfif" alt="Direktur Utama" class="img-fluid">
                            </div>
                            <h4 class="mb-1">Ir. Kasim Kamaluddin, S.H., M.Si.</h4>
                            <p class="text-primary fw-bold">Direktur Utama</p>
                            <p class="text-muted small">Memimpin perusahaan sejak 2019 dengan visi yang jelas dan dedikasi tinggi.</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-dark"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-dark"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Director 2 -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 text-center border-0 shadow-sm">
                        <div class="card-body py-4">
                            <div class="team-member mx-auto mb-3">
                                <img src="assets/images/dk.jfif" alt="Direktur Keuangan" class="img-fluid">
                            </div>
                            <h4 class="mb-1">Santi Sahyuni, S.Si., M.Ke.</h4>
                            <p class="text-primary fw-bold">Direktur Keuangan</p>
                            <p class="text-muted small">Ahli keuangan dengan pengalaman lebih dari 15 tahun di industri ini.</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-dark"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-dark"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Director 3 -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 text-center border-0 shadow-sm">
                        <div class="card-body py-4">
                            <div class="team-member mx-auto mb-3">
                                <img src="assets/images/do.jfif" alt="Direktur Operasional" class="img-fluid">
                            </div>
                            <h4 class="mb-1">Daniel Fernando, S.T., M.Mk.</h4>
                            <p class="text-primary fw-bold">Direktur Operasional</p>
                            <p class="text-muted small">Memastikan semua operasional perusahaan berjalan lancar dan efisien.</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-dark"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-dark"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Director 4 -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 text-center border-0 shadow-sm">
                        <div class="card-body py-4">
                            <div class="team-member mx-auto mb-3">
                                <img src="assets/images/dp.jfif" alt="Direktur Pemasaran" class="img-fluid">
                            </div>
                            <h4 class="mb-1">Sarah Sri Widiyanti, S.H.</h4>
                            <p class="text-primary fw-bold">Direktur Pemasaran</p>
                            <p class="text-muted small">Pakar pemasaran yang telah membangun merek perusahaan menjadi yang terdepan.</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-dark"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-dark"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="#employees" class="btn btn-outline-primary">Lihat Tim Kami <i class="fas fa-arrow-down ms-2"></i></a>
            </div>
        </div>
    </section>

    <!-- Employee Showcase -->
    <section id="employees" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Tim Kami</h2>
                <p class="lead text-muted">Karyawan profesional yang siap melayani Anda</p>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h4 class="card-title">Departemen IT</h4>
                            <div class="row">
                                <?php for ($i = 1; $i <= 4; $i++): ?>
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <img src="assets/images/dp.jfif" alt="Karyawan IT" class="rounded-circle me-3" width="60" height="60">
                                        <div>
                                            <h6 class="mb-0">Nama Karyawan <?= $i ?></h6>
                                            <small class="text-muted">Posisi <?= $i ?></small>
                                        </div>
                                    </div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-body">
                            <h4 class="card-title">Departemen Keuangan</h4>
                            <div class="row">
                                <?php for ($i = 5; $i <= 8; $i++): ?>
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <img src="assets/images/do.jfif" alt="Karyawan Keuangan" class="rounded-circle me-3" width="60" height="60">
                                        <div>
                                            <h6 class="mb-0">Nama Karyawan <?= $i ?></h6>
                                            <small class="text-muted">Posisi <?= $i ?></small>
                                        </div>
                                    </div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Departemen Pemasaran</h4>
                            <div class="row">
                                <?php for ($i = 9; $i <= 12; $i++): ?>
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <img src="assets/images/du.jfif" alt="Karyawan Pemasaran" class="rounded-circle me-3" width="60" height="60">
                                        <div>
                                            <h6 class="mb-0">Nama Karyawan <?= $i ?></h6>
                                            <small class="text-muted">Posisi <?= $i ?></small>
                                        </div>
                                    </div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="benefits" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Keunggulan Perusahaan Kami</h2>
                <p class="lead text-muted">Mengapa memilih kami?</p>
            </div>
            
            <div class="row g-4">
                <!-- Benefit 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 benefit-card shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                                <i class="fas fa-award feature-icon text-primary"></i>
                            </div>
                            <h4 class="mb-3">Pengalaman Lebih dari 10 Tahun</h4>
                            <p class="text-muted">Dengan pengalaman panjang di industri ini, kami memahami kebutuhan Anda dan memiliki solusi terbaik.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Benefit 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 benefit-card shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                                <i class="fas fa-users feature-icon text-primary"></i>
                            </div>
                            <h4 class="mb-3">Tim Profesional</h4>
                            <p class="text-muted">Didukung oleh lebih dari 200 karyawan ahli di bidangnya masing-masing yang siap memberikan pelayanan terbaik.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Benefit 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 benefit-card shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                                <i class="fas fa-thumbs-up feature-icon text-primary"></i>
                            </div>
                            <h4 class="mb-3">Kualitas Terjamin</h4>
                            <p class="text-muted">Produk/layanan kami telah memenuhi standar kualitas tertinggi dengan sertifikasi internasional.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Benefit 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 benefit-card shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                                <i class="fas fa-headset feature-icon text-primary"></i>
                            </div>
                            <h4 class="mb-3">Layanan 24/7</h4>
                            <p class="text-muted">Tim dukungan kami siap membantu Anda kapan saja, setiap hari tanpa hari libur.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Benefit 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 benefit-card shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                                <i class="fas fa-lightbulb feature-icon text-primary"></i>
                            </div>
                            <h4 class="mb-3">Inovasi Terus Menerus</h4>
                            <p class="text-muted">Kami terus berinvestasi dalam penelitian dan pengembangan untuk memberikan solusi terkini.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Benefit 6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 benefit-card shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                                <i class="fas fa-hand-holding-heart feature-icon text-primary"></i>
                            </div>
                            <h4 class="mb-3">Tanggung Jawab Sosial</h4>
                            <p class="text-muted">Kami berkomitmen untuk memberikan dampak positif bagi masyarakat dan lingkungan sekitar.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Galeri Perusahaan</h2>
                <p class="lead text-muted">Momen-momen dalam perjalanan kami</p>
            </div>
            
            <div class="row g-3">
                <div class="col-lg-4 col-md-6">
                    <img src="assets/images/kp.jfif" alt="Kantor Pusat" class="img-fluid gallery-img shadow-sm">
                </div>
                <div class="col-lg-4 col-md-6">
                    <img src="assets/images/tim.jfif" alt="Tim Kami" class="img-fluid gallery-img shadow-sm">
                </div>
                <div class="col-lg-4 col-md-6">
                    <img src="assets/images/acara.jfif" alt="Acara Perusahaan" class="img-fluid gallery-img shadow-sm">
                </div>
                <div class="col-lg-4 col-md-6">
                    <img src="assets/images/fasilitas.jfif" alt="Fasilitas" class="img-fluid gallery-img shadow-sm">
                </div>
                <div class="col-lg-4 col-md-6">
                    <img src="assets/images/pelatihan.jfif" alt="Pelatihan" class="img-fluid gallery-img shadow-sm">
                </div>
                <div class="col-lg-4 col-md-6">
                    <img src="assets/images/penghargaan.jfif" alt="Penghargaan" class="img-fluid gallery-img shadow-sm">
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Bergabunglah Dengan Kami</h2>
            <p class="lead mb-5">Baik sebagai mitra, klien, atau bagian dari tim kami, kami sambut Anda dengan tangan terbuka.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="#contact" class="btn btn-light btn-lg px-4">
                    <i class="fas fa-envelope me-2"></i>Hubungi Kami
                </a>
                <a href="login.php" class="btn btn-outline-light btn-lg px-4 login-btn">
                    <i class="fas fa-sign-in-alt me-2"></i>Login Karyawan
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-4">Hubungi Kami</h2>
                    <p class="lead">Kami senang mendengar dari Anda!</p>
                    
                    <div class="mb-4">
                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-map-marker-alt text-primary me-3 mt-1"></i>
                            <div>
                                <h5 class="mb-1">Alamat</h5>
                                <p class="text-muted mb-0">Jl. Tirtayasa No. 23, Singang - Indramayu, Jawa Barat</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-phone-alt text-primary me-3 mt-1"></i>
                            <div>
                                <h5 class="mb-1">Telepon</h5>
                                <p class="text-muted mb-0">(021) 123-4567</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <i class="fas fa-envelope text-primary me-3 mt-1"></i>
                            <div>
                                <h5 class="mb-1">Email</h5>
                                <p class="text-muted mb-0">info@bwi.com</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h5 class="mb-3">Ikuti Kami</h5>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-dark"><i class="fab fa-facebook-f fa-lg"></i></a>
                            <a href="#" class="text-dark"><i class="fab fa-twitter fa-lg"></i></a>
                            <a href="#" class="text-dark"><i class="fab fa-linkedin-in fa-lg"></i></a>
                            <a href="#" class="text-dark"><i class="fab fa-instagram fa-lg"></i></a>
                            <a href="#" class="text-dark"><i class="fab fa-youtube fa-lg"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="mb-4">Kirim Pesan</h4>
                            <form>
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Nama Anda" required>
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" placeholder="Email Anda" required>
                                </div>
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Subjek">
                                </div>
                                <div class="mb-3">
                                    <textarea class="form-control" rows="4" placeholder="Pesan Anda" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Kirim Pesan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="mb-3"><i class="fas fa-building me-2"></i>PT. BUMI WIRALODRA INDRAMAYU</h5>
                    <p>Perusahaan terkemuka di bidang pelayanan publik yang berkomitmen untuk memberikan solusi terbaik bagi klien kami.</p>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5 class="mb-3">Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#about" class="text-white text-decoration-none">Tentang Kami</a></li>
                        <li class="mb-2"><a href="#vision" class="text-white text-decoration-none">Visi & Misi</a></li>
                        <li class="mb-2"><a href="#team" class="text-white text-decoration-none">Direksi</a></li>
                        <li class="mb-2"><a href="#benefits" class="text-white text-decoration-none">Keunggulan</a></li>
                        <li><a href="#contact" class="text-white text-decoration-none">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="mb-3">Layanan</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Produk/Layanan 1</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Produk/Layanan 2</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Produk/Layanan 3</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Produk/Layanan 4</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="mb-3">Login Karyawan</h5>
                    <p>Untuk karyawan yang ingin mengakses sistem internal perusahaan.</p>
                    <a href="login.php" class="btn btn-outline-light login-btn">
                        <i class="fas fa-sign-in-alt me-2"></i>Login Sekarang
                    </a>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; 2023 PT. BUMI WIRALODRA INDRAMAYU. Semua hak dilindungi.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">Designed with <i class="fas fa-heart text-danger"></i> by C-DEV</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Add shadow to navbar on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled', 'shadow');
            } else {
                navbar.classList.remove('navbar-scrolled', 'shadow');
            }
        });
    </script>
</body>
</html>