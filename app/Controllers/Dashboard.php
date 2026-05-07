<?php
namespace App\Controllers;
use App\Models\FilmModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $filmModel = new FilmModel();
        
        $data = [
            'title'      => 'Dashboard | UTS Film',
            'total_film' => $filmModel->getTotalFilm() // Mengambil jumlah film
        ];

        return view('dashboard/index', $data);
    }
}