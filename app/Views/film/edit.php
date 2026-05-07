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
        .img-thumbnail-dark {
            background-color: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 5px;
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
                    <h3 class="fw-bold m-0" style="color: #f8fafc;"><i class="bi bi-pencil-square me-2 text-danger"></i> Edit Data Film</h3>
                </div>
                
                <!-- Tempat Error JS -->
                <div id="pesanError" class="alert alert-danger d-none border-0" style="background: rgba(225, 29, 72, 0.1); color: #fda4af;">
                    <ul id="listError" class="mb-0"></ul>
                </div>

                <form id="formEditFilm" enctype="multipart/form-data">
                    <input type="hidden" id="id_film" value="<?= $film['id_film']; ?>">

                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Judul Film</label>
                            <input type="text" name="judul_film" class="form-control" value="<?= $film['judul_film']; ?>">
                        </div>
                        
                        <!-- Kolom Kanan -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Genre</label>
                            <input type="text" name="genre" class="form-control" value="<?= $film['genre']; ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Durasi (Menit)</label>
                        <input type="number" name="durasi" class="form-control" value="<?= $film['durasi']; ?>">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label d-block">Poster Gambar</label>
                        <!-- Preview Gambar dengan border dark mode -->
                        <img src="/uploads/<?= $film['gambar']; ?>" id="imgPreview" class="img-thumbnail img-thumbnail-dark mb-3" width="150" alt="Preview">
                        
                        <input type="file" name="gambar" id="gambar" class="form-control" onchange="previewImg()">
                        <input type="hidden" name="gambar_lama" value="<?= $film['gambar']; ?>">
                        <small class="text-secondary mt-2 d-block"><i class="bi bi-info-circle me-1"></i>Biarkan kosong jika tidak ingin mengubah gambar.</small>
                    </div>
                    
                    <hr style="border-color: rgba(255,255,255,0.1);">
                    
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="/film" class="btn btn-outline-light-custom"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                        <button type="submit" class="btn btn-premium" id="btnUpdate"><i class="bi bi-save me-1"></i> Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Script untuk preview gambar
    function previewImg() {
        const gambar = document.querySelector('#gambar');
        const imgPreview = document.querySelector('#imgPreview');
        const fileGambar = new FileReader();
        fileGambar.readAsDataURL(gambar.files[0]);
        fileGambar.onload = function(e) {
            imgPreview.src = e.target.result;
        }
    }

    // Script AJAX untuk submit form
    document.getElementById('formEditFilm').addEventListener('submit', async function(e) {
        e.preventDefault(); 
        
        const btnUpdate = document.getElementById('btnUpdate');
        const kotakError = document.getElementById('pesanError');
        const listError = document.getElementById('listError');
        
        // Simpan teks asli tombol
        const btnOriginalContent = btnUpdate.innerHTML;
        
        const idFilm = document.getElementById('id_film').value;
        
        // Animasi loading pada tombol
        btnUpdate.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
        btnUpdate.disabled = true;
        
        let formData = new FormData(this);

        try {
            const response = await fetch('/film/update/' + idFilm, {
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
                
                // Kembalikan tombol jika error
                btnUpdate.innerHTML = btnOriginalContent;
                btnUpdate.disabled = false;
            } 
            else if (result.status === 'success') {
                setTimeout(() => {
                    alert(result.message); 
                    window.location.href = '/film'; 
                }, 500);
            }

        } catch (error) {
            console.error('Error:', error);
            alert('Gagal menghubungi server!');
            btnUpdate.innerHTML = btnOriginalContent;
            btnUpdate.disabled = false;
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>