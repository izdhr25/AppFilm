<?php
namespace App\Controllers;
use App\Models\FilmModel;

class Film extends BaseController
{
    protected $filmModel;

    public function __construct()
    {
        $this->filmModel = new FilmModel();
    }

    // READ 
    public function index()
    {
        $data = [
            'title' => 'Daftar Film',
            'film'  => $this->filmModel->getAllFilm() // Tinggal panggil dari model
        ];
        return view('film/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Data Film'];
        return view('film/create', $data);
    }

    // CREATE
    public function store()
    {
        // 1. Validasi input
        if (!$this->validate([
            'judul_film' => 'required',
            'genre'      => 'required|alpha_space',
            'durasi'     => 'required|numeric',
            'gambar'     => 'uploaded[gambar]|is_image[gambar]'
        ])) {
            // JIKA ERROR: Kirim response JSON berisi daftar error
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // 2. Proses upload file
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $fileGambar->getRandomName();
        $fileGambar->move('uploads', $namaGambar);

        // 3. Siapkan data
        $data = [
            'judul_film' => $this->request->getVar('judul_film'),
            'genre'      => $this->request->getVar('genre'),
            'durasi'     => $this->request->getVar('durasi'),
            'gambar'     => $namaGambar
        ];

        // 4. Simpan ke database
        $this->filmModel->insertFilm($data);

        // JIKA SUKSES: Kirim response JSON status sukses
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Data berhasil disimpan!'
        ]);
    }

    // VIEW EDIT
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Data Film',
            'film'  => $this->filmModel->getFilmById($id) // Tinggal panggil dari model
        ];
        return view('film/edit', $data);
    }

    // UPDATE
    public function update($id)
    {
        // 1. Tentukan aturan validasi
        $aturanValidasi = [
            'judul_film' => 'required',
            'genre'      => 'required|alpha_space',
            'durasi'     => 'required|numeric'
        ];

        // Jika user memilih gambar baru, tambahkan validasi gambar
        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->getError() != 4) {
            $aturanValidasi['gambar'] = 'is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]';
        }

        // 2. Jalankan validasi
        if (!$this->validate($aturanValidasi)) {
            // JIKA ERROR: Kirim response JSON berisi daftar error
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // 3. Proses gambar
        if ($fileGambar && $fileGambar->getError() == 4) {
            $namaGambar = $this->request->getVar('gambar_lama');
        } else {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads', $namaGambar);
            
            $gambarLama = $this->request->getVar('gambar_lama');
            if ($gambarLama != 'default.jpg' && file_exists('uploads/' . $gambarLama)) {
                unlink('uploads/' . $gambarLama);
            }
        }

        // 4. Siapkan data update
        $data = [
            'judul_film' => $this->request->getVar('judul_film'),
            'genre'      => $this->request->getVar('genre'),
            'durasi'     => $this->request->getVar('durasi'),
            'gambar'     => $namaGambar
        ];

        // 5. Update ke database
        $this->filmModel->updateFilm($id, $data);

        // JIKA SUKSES: Kirim response JSON
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Data film berhasil diperbarui!'
        ]);
    }

    // DELETE
    public function delete($id)
    {
        // Cari nama file gambar sebelum datanya dihapus untuk dihapus juga dari folder
        $film = $this->filmModel->getFilmById($id);
        if($film['gambar'] != 'default.jpg' && file_exists('uploads/' . $film['gambar'])) {
            unlink('uploads/' . $film['gambar']);
        }
        
        // Tinggal panggil fungsi hapus di model
        $this->filmModel->deleteFilm($id);

        return redirect()->to('/film');
    }
}