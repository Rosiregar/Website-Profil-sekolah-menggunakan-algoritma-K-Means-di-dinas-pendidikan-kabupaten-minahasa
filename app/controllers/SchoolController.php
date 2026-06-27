<?php
declare(strict_types=1);

namespace AppControllers;

use AppCore\Controller;

class SchoolController extends Controller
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
        $q = trim($_GET['q'] ?? '');
        $kecamatan = trim($_GET['kecamatan'] ?? '');
        $schools = $schoolModel->search($q, $kecamatan);
        $kecamatans = $schoolModel->getDistinctKecamatan();
        $this->view('schools/index', compact('schools', 'q', 'kecamatan', 'kecamatans'));
    }

    public function upload(): void
    {
        $this->guard();
        if (is_post()) {
            $token = $_POST['csrf_token'] ?? '';
            if (!check_csrf($token)) {
                $error = 'Token tidak valid.';
                $this->view('schools/upload', compact('error'));
                return;
            }
            if (!isset($_FILES['csv']) || $_FILES['csv']['error'] !== UPLOAD_ERR_OK) {
                $error = 'Gagal mengunggah file.';
                $this->view('schools/upload', compact('error'));
                return;
            }
            $tmp = $_FILES['csv']['tmp_name'];
            $schoolModel = $this->model('School');

            $action = $_POST['action'] ?? 'import';
            if ($action === 'preview') {
                $previewRows = $schoolModel->previewCsv($tmp, 10);
                $this->view('schools/upload', compact('previewRows'));
                return;
            }

            [$inserted, $skipped, $errors] = $schoolModel->importCsv($tmp);
            $success = "Berhasil: $inserted, Lewati: $skipped";
            $this->view('schools/upload', compact('success', 'errors'));
            return;
        }

        $this->view('schools/upload');
    }
}


