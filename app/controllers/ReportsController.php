<?php
declare(strict_types=1);

namespace AppControllers;

use AppCore\Controller;

class ReportsController extends Controller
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
        $kecamatans = $schoolModel->getDistinctKecamatan();
        $q = trim($_GET['q'] ?? '');
        $kecamatan = trim($_GET['kecamatan'] ?? '');
        $jenjang = trim($_GET['jenjang'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $rows = $schoolModel->filter($q, $kecamatan, $jenjang, $status);
        $this->view('dashboard/reports', [
            'kecamatans' => $kecamatans,
            'title' => 'Laporan',
            'q' => $q,
            'kecamatan' => $kecamatan,
            'jenjang' => $jenjang,
            'status' => $status,
            'rows' => $rows,
        ]);
    }

    public function exportCsv(): void
    {
        $this->guard();
        $schoolModel = $this->model('School');
        $q = trim($_GET['q'] ?? '');
        $kecamatan = trim($_GET['kecamatan'] ?? '');
        $jenjang = trim($_GET['jenjang'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $rows = $schoolModel->filter($q, $kecamatan, $jenjang, $status);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=laporan_sekolah.csv');
        $out = fopen('php://output', 'w');
        // Semicolon delimiter
        fprintf($out, "%s\n", 'id_sekolah;kecamatan;nama_sekolah;jenjang;status;siswa;guru_l;guru_p');
        foreach ($rows as $r) {
            $line = [
                (string)($r['id_sekolah'] ?? ''),
                (string)$r['kecamatan'],
                (string)$r['nama_sekolah'],
                (string)($r['jenjang'] ?? ''),
                (string)($r['status'] ?? ''),
                (string)($r['siswa'] ?? 0),
                (string)($r['guru_l'] ?? 0),
                (string)($r['guru_p'] ?? 0),
            ];
            fprintf($out, "%s\n", implode(';', $line));
        }
        fclose($out);
        exit;
    }
}



