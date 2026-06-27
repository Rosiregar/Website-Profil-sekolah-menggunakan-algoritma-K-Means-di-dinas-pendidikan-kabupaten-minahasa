<?php
declare(strict_types=1);

namespace AppControllers;

use AppCore\Controller;

class VisualizationController extends Controller
{
    private function guard(): void
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('Auth/login');
        }
    }

    public function index(): void
    {
        $this->guard();
        $schoolModel = $this->model('School');
        $rows = $schoolModel->getOrderedRows();
        $byKec = $schoolModel->getCountsByKecamatan();
        $byJenjang = $schoolModel->getCountsByJenjang();

        $features = ['siswa', 'guru_l', 'guru_p'];
        $x = $_GET['x'] ?? 'siswa';
        $y = $_GET['y'] ?? 'guru_l';

        $this->view('dashboard/visualization', [
            'title' => 'Visualisasi',
            'rows' => $rows,
            'byKec' => $byKec,
            'byJenjang' => $byJenjang,
            'features' => $features,
            'x' => $x,
            'y' => $y,
        ]);
    }
}



