<?php
declare(strict_types=1);

namespace AppControllers;

use AppCore\Controller;

class ClusterController extends Controller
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
        // Default features align with new schema (numeric)
        $features = ['siswa', 'guru_l', 'guru_p'];
        $selected = $_GET['features'] ?? $features;
        $k = max(2, (int)($_GET['k'] ?? 3));
        $ran = isset($_GET['run']);

        $data = $schoolModel->getFeatureMatrix(is_array($selected) ? $selected : $features);

        $clusterer = $this->model('Clusterer');
        $result = null; $silhouette = null; $descriptions = [];
        if ($ran && !empty($data['matrix'])) {
            $result = $clusterer->kmeans($data['matrix'], $k);
            $silhouette = $clusterer->silhouette($data['matrix'], $result['labels']);
            $descriptions = $clusterer->describeClusters($result['centroids'], is_array($selected)? $selected : $features);
        }

        $rows = $schoolModel->getOrderedRows();
        $this->view('schools/clusters', [
            'features' => $features,
            'selected' => $selected,
            'k' => $k,
            'labels' => $result['labels'] ?? [],
            'centroids' => $result['centroids'] ?? [],
            'names' => $data['names'] ?? [],
            'rows' => $rows,
            'ran' => $ran,
            'silhouette' => $silhouette,
            'descriptions' => $descriptions,
            'selectedFeatures' => is_array($selected)? $selected : $features,
        ]);
    }
}


