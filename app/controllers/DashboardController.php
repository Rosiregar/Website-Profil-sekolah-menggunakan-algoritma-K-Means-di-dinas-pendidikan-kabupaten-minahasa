<?php
declare(strict_types=1);

namespace AppControllers;

use AppCore\Controller;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->guard();
        $schoolModel = $this->model('School');
        $stats = $schoolModel->getSummaryStats();
        $this->view('dashboard/index', [
            'title' => 'Dashboard Admin',
            'stats' => $stats,
        ]);
    }

    private function guard(): void
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('Auth/login');
        }
    }
}


