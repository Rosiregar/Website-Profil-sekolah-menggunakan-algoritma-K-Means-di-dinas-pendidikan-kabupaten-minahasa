<?php
declare(strict_types=1);

namespace AppControllers;

use AppCore\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
		$this->view('home/landing', [
            'title' => 'Analisis Profil Siswa Minahasa',
		], 'public');
    }
}


