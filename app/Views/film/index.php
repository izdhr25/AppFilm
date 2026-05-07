<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <link rel="icon" type="image/jpeg" href="/favicon.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0b0f19; /* Warna gelap biru dongker ala bioskop */
            color: #e2e8f0;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Tombol Utama Ala Bioskop */
        .btn-premium {
            background: linear-gradient(135deg, #e11d48, #be123c);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(225, 29, 72, 0.3);
            font-weight: 500;
        }
        .btn-premium:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 15px 25px rgba(225, 29, 72, 0.5);
        }

        /* Glassmorphism Card (Wadah Tabel) */
        .table-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            margin-bottom: 50px;
        }

        /* Styling Custom Tabel Dark Mode */
        .table-custom {
            color: #e2e8f0;
            border-color: rgba(255, 255, 255, 0.05);
            margin-top: 20px !important;
        }
        .table-custom thead th {
            background-color: rgba(15, 23, 42, 0.8);
            color: #cbd5e1;
            border-bottom: 2px solid #e11d48; /* Garis merah aksen di bawah header */
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 15px;
            border-top: none;
        }
        .table-custom tbody td {
            background-color: transparent !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 10px;
            vertical-align: middle; /* Teks di tengah vertikal sejajar dengan gambar */
        }
        .table-custom tbody tr:hover td {
            background-color: rgba(255, 255, 255, 0.03) !important;
        }

        /* Styling Gambar Poster di Tabel */
        .poster-img {
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.4);
            transition: transform 0.3s ease;
            object-fit: cover;
            height: 120px;
            width: 85px;
        }
        .poster-img:hover {
            transform: scale(1.1);
        }

        /* Tombol Aksi (Edit & Hapus) */
        .btn-action {
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        /* === OVERRIDE DATATABLES CSS UNTUK DARK MODE === */
        div.dataTables_wrapper div.dataTables_length select,
        div.dataTables_wrapper div.dataTables_filter input {
            background-color: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #f8fafc;
            border-radius: 8px;
            padding: 5px 10px;
        }
        div.dataTables_wrapper div.dataTables_length select:focus,
        div.dataTables_wrapper div.dataTables_filter input:focus {
            outline: none;
            border-color: #e11d48;
            box-shadow: 0 0 0 0.25rem rgba(225, 29, 72, 0.25);
        }
        div.dataTables_wrapper div.dataTables_info,
        div.dataTables_wrapper div.dataTables_length label,
        div.dataTables_wrapper div.dataTables_filter label {
            color: #94a3b8 !important;
            font-weight: 400;
        }
        /* Pagination */
        .page-item.active .page-link {
            background-color: #e11d48;
            border-color: #e11d48;
            box-shadow: 0 4px 10px rgba(225, 29, 72, 0.3);
        }
        .page-item .page-link {
            background-color: rgba(15, 23, 42, 0.6);
            border-color: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
        }
        .page-item.disabled .page-link {
            background-color: rgba(15, 23, 42, 0.3);
            border-color: rgba(255, 255, 255, 0.05);
            color: #64748b;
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
    
    <!-- Wadah Glassmorphism -->
    <div class="table-card">
        
        <!-- Header Tabel & Tombol Tambah -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
            <h3 class="fw-bold m-0" style="color: #f8fafc;">
                <i class="bi bi-collection-play me-2 text-danger"></i> Koleksi Data Film
            </h3>
            <a href="/film/create" class="btn btn-premium">
                <i class="bi bi-plus-lg me-1"></i> Tambah Film Baru
            </a>
        </div>

        <!-- Tabel Dibungkus table-responsive agar tidak rusak di HP -->
        <div class="table-responsive pb-2">
            <!-- Menghapus table-striped & table-bordered, menggantinya dengan table-custom -->
            <table id="tableFilm" class="table table-custom w-100">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th class="text-center" width="15%">Poster</th>
                        <th width="25%">Judul Film</th>
                        <th width="20%">Genre</th>
                        <th class="text-center" width="15%">Durasi</th>
                        <th class="text-center" width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($film as $f) : ?>
                    <tr>
                        <td class="text-center fw-bold text-secondary"><?= $i++; ?></td>
                        
                        <!-- Gambar diberi class poster-img agar melengkung dan seragam -->
                        <td class="text-center">
                            <img src="/uploads/<?= $f['gambar']; ?>" class="poster-img" alt="Poster <?= $f['judul_film']; ?>">
                        </td>
                        
                        <td class="fw-bold" style="color: #f8fafc; font-size: 1.1rem;"><?= $f['judul_film']; ?></td>
                        
                        <td>
                            <!-- Genre dibungkus badge agar lebih manis -->
                            <span class="badge" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: #cbd5e1; font-weight: normal; padding: 6px 10px;">
                                <?= $f['genre']; ?>
                            </span>
                        </td>
                        
                        <td class="text-center">
                            <i class="bi bi-clock me-1 text-white"></i> <?= $f['durasi']; ?> <span class="text-white" style="font-size: 0.85rem;">Mnt</span>
                        </td>
                        
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="/film/edit/<?= $f['id_film']; ?>" class="btn btn-outline-info btn-action">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                
                                <form action="/film/delete/<?= $f['id_film']; ?>" method="post" class="d-inline m-0">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-outline-danger btn-action" onclick="return confirm('Apakah Anda yakin ingin menghapus film <?= $f['judul_film']; ?> dari database?');">
                                        <i class="bi bi-trash3"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        // Implementasi Plugin Datatables dengan kustomisasi bahasa Indonesia (Opsional tapi keren)
        $('#tableFilm').DataTable({
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Maaf, data film tidak ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data yang tersedia",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "search": "Cari Film:",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    });
</script>
</body>
</html>