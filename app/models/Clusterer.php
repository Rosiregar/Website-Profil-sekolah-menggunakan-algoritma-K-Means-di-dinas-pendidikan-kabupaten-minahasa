<?php
declare(strict_types=1);

namespace AppModels;

class Clusterer
{
    public function kmeans(array $data, int $k = 3, int $maxIter = 100): array
    {
        if ($k < 2) { $k = 2; }
        $n = count($data);
        if ($n === 0) return ['labels' => [], 'centroids' => []];
        $d = count($data[0]);

        // Initialize centroids with first k points (simple, deterministic)
        $centroids = array_slice($data, 0, min($k, $n));
        while (count($centroids) < $k) { $centroids[] = $data[array_rand($data)]; }

        $labels = array_fill(0, $n, 0);

        for ($iter = 0; $iter < $maxIter; $iter++) {
            $changed = false;

            // Assign step
            for ($i = 0; $i < $n; $i++) {
                $bestK = 0; $bestDist = PHP_FLOAT_MAX;
                for ($c = 0; $c < $k; $c++) {
                    $dist = $this->squaredDistance($data[$i], $centroids[$c]);
                    if ($dist < $bestDist) { $bestDist = $dist; $bestK = $c; }
                }
                if ($labels[$i] !== $bestK) { $labels[$i] = $bestK; $changed = true; }
            }

            // Update step
            $newCentroids = array_fill(0, $k, array_fill(0, $d, 0.0));
            $counts = array_fill(0, $k, 0);
            for ($i = 0; $i < $n; $i++) {
                $c = $labels[$i];
                $counts[$c]++;
                for ($j = 0; $j < $d; $j++) { $newCentroids[$c][$j] += $data[$i][$j]; }
            }
            for ($c = 0; $c < $k; $c++) {
                if ($counts[$c] > 0) {
                    for ($j = 0; $j < $d; $j++) { $newCentroids[$c][$j] /= $counts[$c]; }
                } else {
                    // Reinitialize empty cluster randomly
                    $newCentroids[$c] = $data[array_rand($data)];
                }
            }
            $centroids = $newCentroids;

            if (!$changed) break;
        }

        return ['labels' => $labels, 'centroids' => $centroids];
    }

    private function squaredDistance(array $a, array $b): float
    {
        $sum = 0.0; $m = min(count($a), count($b));
        for ($i = 0; $i < $m; $i++) { $sum += ($a[$i] - $b[$i]) ** 2; }
        return $sum;
    }

    /**
     * Compute mean Silhouette score for clustering result.
     * O(n^2) implementation suitable for medium-sized datasets.
     */
    public function silhouette(array $data, array $labels): float
    {
        $n = count($data);
        if ($n === 0) return 0.0;
        // Group indices by cluster
        $clusters = [];
        for ($i = 0; $i < $n; $i++) {
            $clusters[$labels[$i]][] = $i;
        }
        if (count($clusters) < 2) return 0.0;

        $scores = [];
        for ($i = 0; $i < $n; $i++) {
            $ci = $labels[$i];
            $intraIdx = $clusters[$ci];
            // a(i): average distance to same-cluster points
            $a = 0.0; $aCount = 0;
            foreach ($intraIdx as $j) {
                if ($j === $i) continue;
                $a += sqrt($this->squaredDistance($data[$i], $data[$j]));
                $aCount++;
            }
            $a = $aCount > 0 ? $a / $aCount : 0.0;

            // b(i): minimum average distance to other clusters
            $b = PHP_FLOAT_MAX;
            foreach ($clusters as $c => $members) {
                if ($c === $ci) continue;
                $sum = 0.0; $cnt = 0;
                foreach ($members as $j) {
                    $sum += sqrt($this->squaredDistance($data[$i], $data[$j]));
                    $cnt++;
                }
                if ($cnt > 0) {
                    $avg = $sum / $cnt;
                    if ($avg < $b) { $b = $avg; }
                }
            }

            $s = 0.0;
            if ($a === 0.0 && $b === 0.0) {
                $s = 0.0;
            } else {
                $s = ($b - $a) / max($a, $b);
            }
            $scores[] = $s;
        }
        return count($scores) ? array_sum($scores) / count($scores) : 0.0;
    }

    /**
     * Describe clusters using centroid magnitudes per feature.
     * Uses min-max scaling across clusters to tag High/Medium/Low.
     * featureNames are lower_snake_case.
     */
    public function describeClusters(array $centroids, array $featureNames): array
    {
        $k = count($centroids); if ($k === 0) return [];
        $d = count($centroids[0]);
        $mins = array_fill(0, $d, PHP_FLOAT_MAX);
        $maxs = array_fill(0, $d, -PHP_FLOAT_MAX);
        for ($c = 0; $c < $k; $c++) {
            for ($j = 0; $j < $d; $j++) {
                $v = $centroids[$c][$j];
                if ($v < $mins[$j]) $mins[$j] = $v;
                if ($v > $maxs[$j]) $maxs[$j] = $v;
            }
        }
        $desc = [];
        for ($c = 0; $c < $k; $c++) {
            $parts = [];
            for ($j = 0; $j < $d; $j++) {
                $range = max(1e-9, $maxs[$j] - $mins[$j]);
                $norm = ($centroids[$c][$j] - $mins[$j]) / $range; // 0..1
                $label = null;
                if ($norm >= 0.66) $label = 'tinggi';
                elseif ($norm <= 0.33) $label = 'rendah';
                else $label = 'sedang';
                // Make human label from feature name
                $fname = strtoupper(str_replace('_', ' ', $featureNames[$j] ?? ('F'.($j+1))));
                $parts[] = $fname.' '.$label;
            }
            $desc[$c] = implode('; ', $parts);
        }
        return $desc;
    }
}


