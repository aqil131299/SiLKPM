<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem LKPM - Laporan Kegiatan Penanaman Modal</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }
        .btn-hero {
            padding: 15px 40px;
            font-size: 1.1rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        .feature-card {
            padding: 2rem;
            text-align: center;
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #667eea;
        }
        .features-section {
            padding: 80px 0;
            background-color: #f8f9fa;
        }
        .stats-section {
            padding: 60px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stat-item {
            text-align: center;
            padding: 20px;
        }
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .hero-image {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Sistem LKPM</h1>
                    <p class="hero-subtitle">
                        Sistem Penyortiran dan Monitoring Laporan Kegiatan Penanaman Modal
                    </p>
                    <p class="mb-4">
                        Kelola data perusahaan dan laporan LKPM dengan mudah, efisien, dan terorganisir. 
                        Sistem otomatis untuk sorting, notifikasi, dan pelaporan tahunan.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="/login" class="btn btn-light btn-hero">
                            <i class="fas fa-sign-in-alt"></i> Masuk Sistem
                        </a>
                        <a href="#features" class="btn btn-outline-light btn-hero">
                            <i class="fas fa-info-circle"></i> Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-image text-center">
                        <i class="fas fa-chart-line" style="font-size: 15rem; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Fitur Unggulan</h2>
                <p class="lead text-muted">Solusi lengkap untuk manajemen LKPM</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-upload"></i>
                        </div>
                        <h4>Import Excel Otomatis</h4>
                        <p class="text-muted">
                            Upload data perusahaan dan LKPM langsung dari Excel dengan validasi duplikat otomatis
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-sort-amount-down"></i>
                        </div>
                        <h4>Sorting Otomatis</h4>
                        <p class="text-muted">
                            Klasifikasi perusahaan: Aktif (Hijau), Tidak Aktif (Kuning), Tidak Pernah (Merah)
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h4>Notifikasi Otomatis</h4>
                        <p class="text-muted">
                            Kirim reminder email otomatis tanggal 1-5 setiap triwulan untuk perusahaan yang belum lapor
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h4>Dashboard Interaktif</h4>
                        <p class="text-muted">
                            Visualisasi data real-time dengan chart dan statistik lengkap
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-file-excel"></i>
                        </div>
                        <h4>Laporan Tahunan</h4>
                        <p class="text-muted">
                            Generate laporan agregat tahunan otomatis dengan export ke Excel
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Keamanan Terjamin</h4>
                        <p class="text-muted">
                            Sistem dilindungi dengan autentikasi dan compliance UU PDP Indonesia
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h5>Sorting Otomatis</h5>
                        <p class="mb-0">Status perusahaan ter-update real-time</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h5>Hemat Waktu</h5>
                        <p class="mb-0">Proses manual jadi otomatis</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">
                            <i class="fas fa-database"></i>
                        </div>
                        <h5>Data Terpusat</h5>
                        <p class="mb-0">Semua informasi dalam satu sistem</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h5>Responsive</h5>
                        <p class="mb-0">Akses dari device apapun</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-4">Siap Memulai?</h2>
            <p class="lead mb-4">Kelola LKPM Anda dengan lebih efisien hari ini</p>
            <a href="/login" class="btn btn-primary btn-lg px-5 py-3">
                <i class="fas fa-sign-in-alt"></i> Masuk ke Sistem
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-chart-line"></i> Sistem LKPM</h5>
                    <p class="text-muted">Laporan Kegiatan Penanaman Modal</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted mb-0">
                        &copy; <?= date('Y') ?> Sistem LKPM. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>