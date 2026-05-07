<?php
namespace App\Models;
use CodeIgniter\Model;

class FilmModel extends Model
{
    protected $table      = 'tbfilm';
    protected $primaryKey = 'id_film';
    protected $allowedFields = ['judul_film', 'genre', 'durasi', 'gambar'];

    // 1. Fungsi READ: Menampilkan semua data film
    public function getAllFilm()
    {
        return $this->findAll();
    }

    // 2. Fungsi READ: Menampilkan satu data film berdasarkan ID
    public function getFilmById($id)
    {
        return $this->find($id);
    }

    // 3. Fungsi CREATE: Menyimpan data baru ke database
    public function insertFilm($data)
    {
        return $this->insert($data);
    }

    // 4. Fungsi UPDATE: Mengubah data yang ada di database
    public function updateFilm($id, $data)
    {
        return $this->update($id, $data);
    }

    // 5. Fungsi DELETE: Menghapus data dari database
    public function deleteFilm($id)
    {
        return $this->delete($id);
    }

    // Fungsi untuk Dashboard: Menghitung total data film
    public function getTotalFilm()
    {
        return $this->countAllResults();
    }
}