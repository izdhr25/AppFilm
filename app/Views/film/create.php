<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <link rel="icon" type="image/jpeg" href="/favicon.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0b0f19;
            color: #e2e8f0;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Styling Khusus untuk Wadah Form (Glassmorphism) */
        .form-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            margin-bottom: 50px;
        }

        /* Styling Label Input */
        .form-label {
            color: #cbd5e1;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }

        /* Styling Input Field Dark Mode */
        .form-control {
            background-color: rgba(15, 23, 42, 0.6) !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #f8fafc !important;
            border-radius: 12px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        /* Efek saat input diklik (Focus) */
        .form-control:focus {
            background-color: rgba(15, 23, 42, 0.9) !important;
            border-color: #e11d48;
            box-shadow: 0 0 0 0.25rem rgba(225, 29, 72, 0.25);
        }

        /* Styling tombol "Choose File" di dalam input gambar */
        .form-control::file-selector-button {
            background-color: #334155;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 5px 15px;
            margin-right: 15px;
            transition: background-color 0.3s;
            cursor: pointer;
        }
        .form-control::file-selector-button:hover {
            background-color: #475569;
        }

        /* Styling Thumbnail Preview Gambar Dark Mode */
        .img-preview-wrapper {
            max-width: 200px;
            display: none; /* Disembunyikan secara default */
            margin-bottom: 15px;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }
        
        .img-preview-wrapper.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Tombol Utama Ala Bioskop */
        .btn-premium {
            background: linear-gradient(135deg, #e11d48, #be123c);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(225, 29, 72, 0.3);
            font-weight: 600;
        }
        .btn-premium:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 15px 25px rgba(225, 29, 72, 0.5);
        }

        /* Tombol Kembali */
        .btn-outline-light-custom {
            border: 1px solid rgba(255,255,255,0.2);
            color: #cbd5e1;
            border-radius: 10px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }
        .btn-outline-light-custom:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
    </style>
</head>
<body>

<!-- Navbar Minimalis -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">🎬 AppFilm</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="/film">Daftar Film</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Form Card dengan Efek Kaca -->
            <div class="form-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold m-0" style="color: #f8fafc;"><i class="bi bi-film me-2 text-danger"></i> Tambah Data Film</h3>
                </div>
                
                <!-- Tempat Error JS -->
                <div id="pesanError" class="alert alert-danger d-none border-0" style="background: rgba(225, 29, 72, 0.1); color: #fda4af;">
                    <ul id="listError" class="mb-0"></ul>
                </div>
                
                <form id="formFilm" enctype="multipart/form-data">
                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Judul Film</label>
                            <input type="text" name="judul_film" class="form-control" placeholder="Contoh: The Matrix">
                        </div>
                        
                        <!-- Kolom Kanan -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Genre</label>
                            <input type="text" name="genre" class="form-control" placeholder="Contoh: Action (Hanya Huruf)">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Durasi (Menit)</label>
                        <input type="number" name="durasi" class="form-control" placeholder="Contoh: 120">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label d-block">Poster Gambar</label>
                        
                        <!-- Tempat Preview Gambar -->
                        <div class="img-preview-wrapper" id="previewWrapper">
                            <img src="" id="imgPreview" class="img-fluid" alt="Preview Gambar">
                        </div>
                        
                        <!-- Input File -->
                        <input type="file" name="gambar" id="gambar" class="form-control" onchange="previewImg()">
                        <small class="text-secondary mt-1 d-block"><i class="bi bi-info-circle me-1"></i>Format yang diizinkan: JPG, JPEG, PNG.</small>
                    </div>
                    
                    <hr style="border-color: rgba(255,255,255,0.1);">
                    
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="/film" class="btn btn-outline-light-custom"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                        <button type="submit" class="btn btn-premium" id="btnSimpan"><i class="bi bi-save me-1"></i> Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // FUNGSI UNTUK MENAMPILKAN PREVIEW GAMBAR
    function previewImg() {
        const gambar = document.querySelector('#gambar');
        const imgPreview = document.querySelector('#imgPreview');
        const previewWrapper = document.querySelector('#previewWrapper');
        
        // Cek apakah ada file yang dipilih
        if (gambar.files && gambar.files[0]) {
            const fileGambar = new FileReader();
            
            // Tampilkan wadah gambar
            previewWrapper.classList.add('show');
            
            fileGambar.readAsDataURL(gambar.files[0]);
            
            // Ubah src image
            fileGambar.onload = function(e) {
                imgPreview.src = e.target.result;
            }
        } else {
            // Sembunyikan jika dibatalkan/kosong
            previewWrapper.classList.remove('show');
            imgPreview.src = '';
        }
    }

    // FUNGSI AJAX UNTUK SUBMIT FORM
    document.getElementById('formFilm').addEventListener('submit', async function(e) {
        e.preventDefault(); 
        
        const btnSimpan = document.getElementById('btnSimpan');
        const kotakError = document.getElementById('pesanError');
        const listError = document.getElementById('listError');
        
        // Simpan konten asli tombol
        const btnOriginalContent = btnSimpan.innerHTML;
        
        btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
        btnSimpan.disabled = true;
        
        let formData = new FormData(this);

        try {
            const response = await fetch('/film/store', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const result = await response.json();

            if (result.status === 'error') {
                kotakError.classList.remove('d-none');
                listError.innerHTML = '';
                
                for (const key in result.errors) {
                    listError.innerHTML += `<li><i class="bi bi-exclamation-circle me-1"></i> ${result.errors[key]}</li>`;
                }
                
                btnSimpan.innerHTML = btnOriginalContent;
                btnSimpan.disabled = false;
                
                // Scroll sedikit ke atas agar pesan error terlihat
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } 
            else if (result.status === 'success') {
                setTimeout(() => {
                    alert(result.message);
                    window.location.href = '/film';
                }, 500);
            }

        } catch (error) {
            console.error('Terjadi kesalahan:', error);
            alert('Gagal menghubungi server!');
            btnSimpan.innerHTML = btnOriginalContent;
            btnSimpan.disabled = false;
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>