<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <link rel="icon" type="image/jpeg" href="/favicon.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Tambahan: Font Poppins & Bootstrap Icons untuk kesan modern/premium -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        /* Mengganti font bawaan dan mengubah warna background menjadi tema Bioskop Gelap */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0b0f19; /* Warna gelap biru dongker ala bioskop */
            color: #e2e8f0;
            overflow-x: hidden;
        }

        /* Hero Section Premium Ala Streaming App */
        .hero-section {
            background: linear-gradient(to right, rgba(11, 15, 25, 1) 10%, rgba(11, 15, 25, 0.4) 100%), 
                        url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1470&auto=format&fit=crop') center/cover no-repeat;
            color: white;
            padding: 120px 40px;
            border-radius: 20px;
            margin-top: 30px;
            margin-bottom: 50px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Tombol Utama */
        .btn-premium {
            background: linear-gradient(135deg, #e11d48, #be123c); /* Warna merah ala bioskop */
            color: white;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(225, 29, 72, 0.3);
        }
        .btn-premium:hover {
            transform: scale(1.05);
            color: white;
            box-shadow: 0 15px 25px rgba(225, 29, 72, 0.5);
        }

        /* Glassmorphism Card (Transparan layaknya kaca) */
        .stat-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            border-radius: 20px;
            color: white;
        }
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4) !important;
            border-color: rgba(225, 29, 72, 0.5);
        }

        /* Ikon Dekorasi */
        .icon-circle {
            width: 60px;
            height: 60px;
            background: rgba(225, 29, 72, 0.1);
            color: #e11d48;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 15px auto;
        }

        /* Badge kecil untuk label UTS */
        .badge-uts {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.2);
            color: #cbd5e1;
            font-weight: 400;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">🎬 AppFilm</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="/">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/film">Daftar Film</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Hero Section (Tampilan ala Header Streaming App) -->
        <div class="hero-section text-start">
            <span class="badge badge-uts rounded-pill px-3 py-2 mb-3">Tugas UTS Web Lanjut</span>
            <h1 class="display-4 fw-bold mb-3" style="line-height: 1.2;">Jelajahi Dunia<br><span style="color: #e11d48;">Sinema Tanpa Batas</span></h1>
            <p class="lead mb-4 text-light" style="max-width: 500px; font-weight: 300;">
                Kelola koleksi film favorit Anda dengan mudah. Temukan genre terbaik dan atur daftar tontonan dengan pengalaman visual yang memukau.
            </p>
            <a href="/film" class="btn btn-premium btn-lg fw-bold px-5 rounded-pill shadow-sm">
                Kelola Film Sekarang <i class="bi bi-play-circle-fill ms-2"></i>
            </a>
        </div>

        <!-- Bagian Layanan / Statistik (Dibuat grid 3 kolom agar lebih berisi) -->
        <div class="row justify-content-center mb-5 g-4">
            
            <!-- Card 1: Total Film (Variabel Utama) -->
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow text-center h-100">
                    <div class="card-body py-4">
                        <div class="icon-circle">
                            <i class="bi bi-film"></i>
                        </div>
                        <h5 class="card-title text-uppercase fw-bold mb-2" style="font-size: 0.9rem; color: #94a3b8;">Total Koleksi</h5>
                        <h1 class="display-4 fw-bold mb-3" style="color: #e2e8f0;"><?= $total_film; ?> <span style="font-size: 1rem; color: #64748b; font-weight: 400;">Judul</span></h1>
                        <a href="/film" class="btn btn-outline-light rounded-pill px-4 btn-sm mt-2">Lihat Daftar</a>
                    </div>
                </div>
            </div>

            <!-- Card 2: Tambahan Estetika -->
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow text-center h-100">
                    <div class="card-body py-4">
                        <div class="icon-circle" style="color: #0ea5e9; background: rgba(14, 165, 233, 0.1);">
                            <i class="bi bi-camera-video-fill"></i>
                        </div>
                        <h5 class="card-title text-uppercase fw-bold mb-2" style="font-size: 0.9rem; color: #94a3b8;">Kualitas HD</h5>
                        <h1 class="display-4 fw-bold mb-3" style="color: #e2e8f0;">4K</h1>
                        <p class="text-muted small mt-2">Dukungan resolusi tinggi.</p>
                    </div>
                </div>
            </div>

            <!-- Card 3: Tambahan Estetika -->
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow text-center h-100">
                    <div class="card-body py-4">
                        <div class="icon-circle" style="color: #10b981; background: rgba(16, 185, 129, 0.1);">
                            <i class="bi bi-collection-play-fill"></i>
                        </div>
                        <h5 class="card-title text-uppercase fw-bold mb-2" style="font-size: 0.9rem; color: #94a3b8;">Manajemen</h5>
                        <h1 class="display-4 fw-bold mb-3" style="color: #e2e8f0;">Mudah</h1>
                        <p class="text-muted small mt-2">Sistem terintegrasi.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>