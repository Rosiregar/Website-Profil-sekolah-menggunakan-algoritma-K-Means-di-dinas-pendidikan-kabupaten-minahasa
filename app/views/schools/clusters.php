<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">K-Means Clustering</h3>
</div>

<form class="row g-2 mb-3" method="get" action="<?= base_url('Cluster/index') ?>">
  <div class="col-md-2">
    <label class="form-label">Jumlah Cluster (k)</label>
    <input type="number" min="2" max="10" name="k" value="<?= (int)$k ?>" class="form-control">
  </div>
  <div class="col-md-8">
    <label class="form-label">Fitur</label>
    <div class="d-flex flex-wrap gap-3">
      <?php foreach ($features as $f): $checked = (is_array($selected) && in_array($f, $selected)); ?>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="features[]" value="<?= htmlspecialchars($f) ?>" id="f_<?= htmlspecialchars($f) ?>" <?= $checked?'checked':'' ?>>
          <label class="form-check-label" for="f_<?= htmlspecialchars($f) ?>"><?= htmlspecialchars(strtoupper(str_replace('_',' ',$f))) ?></label>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="col-md-2">
    <label class="form-label">Skaler</label>
    <select name="scaler" class="form-select">
      <option value="none">None</option>
      <option value="standard">Standard</option>
      <option value="minmax">MinMax</option>
    </select>
  </div>
  <div class="col-md-2 align-self-end">
    <input type="hidden" name="run" value="1">
    <button class="btn btn-primary w-100">Run</button>
  </div>
</form>

<?php if (!empty($labels) && !empty($ran)): ?>
  <div class="card mb-3">
    <div class="card-body">
      <h5 class="card-title">Hasil Cluster</h5>
      <?php if (isset($silhouette)): ?>
        <div class="mb-2"><span class="badge bg-success">Silhouette: <?= number_format((float)$silhouette, 3) ?></span></div>
      <?php endif; ?>
      <?php if (!empty($descriptions)): ?>
        <div class="mb-3">
          <ul class="mb-0">
            <?php foreach ($descriptions as $idx => $text): ?>
              <li><strong>C<?= (int)$idx ?></strong>: <?= htmlspecialchars($text) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <div class="table-responsive">
        <table class="table table-bordered table-sm">
          <thead><tr>
            <th>ID Sekolah</th>
            <th>Kecamatan</th>
            <th>Nama Sekolah</th>
            <th>Jenjang</th>
            <th>Status</th>
            <th>Siswa</th>
            <th>Guru L</th>
            <th>Guru P</th>
            <th>Cluster</th>
          </tr></thead>
          <tbody>
            <?php foreach ($labels as $i => $c): $r = $rows[$i] ?? []; ?>
              <tr>
                <td><?= htmlspecialchars((string)($r['id_sekolah'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($r['kecamatan'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($r['nama_sekolah'] ?? ($names[$i] ?? ''))) ?></td>
                <td><?= htmlspecialchars((string)($r['jenjang'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($r['status'] ?? '')) ?></td>
                <td><?= (int)($r['siswa'] ?? 0) ?></td>
                <td><?= (int)($r['guru_l'] ?? 0) ?></td>
                <td><?= (int)($r['guru_p'] ?? 0) ?></td>
                <td><span class="badge bg-secondary">C<?= (int)$c ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Visualisasi (Scatter 2 Fitur)</h5>
      <canvas id="chartCluster" height="100"></canvas>
      <div class="form-text">Plot menggunakan 2 fitur pertama yang dipilih.</div>
    </div>
  </div>

  <div class="row mt-3 g-3">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <h6 class="card-title">Centroid per Fitur</h6>
          <div class="table-responsive">
            <table class="table table-sm table-bordered">
              <thead>
                <tr>
                  <th>Cluster</th>
                  <?php foreach (($selectedFeatures ?? []) as $f): ?>
                    <th><?= htmlspecialchars(strtoupper(str_replace('_',' ',$f))) ?></th>
                  <?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php foreach (($centroids ?? []) as $idx => $cen): ?>
                  <tr>
                    <td><span class="badge bg-secondary">C<?= (int)$idx ?></span></td>
                    <?php foreach ($cen as $v): ?>
                      <td><?= number_format((float)$v, 2) ?></td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <h6 class="card-title">Silhouette Score</h6>
          <?php if (isset($silhouette)): ?>
            <div class="fs-3 fw-semibold"><?= number_format((float)$silhouette, 3) ?></div>
            <div class="text-muted">Nilai mendekati 1 menandakan pemisahan cluster yang lebih baik.</div>
          <?php else: ?>
            <div class="text-muted">Jalankan clustering untuk melihat skor.</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <script>
  // Scatter 2 fitur pertama
  (function() {
    const labels = <?= json_encode(array_values($labels)) ?>;
    const rows = <?= json_encode(array_values($rows)) ?>;
    const selectedFeatures = <?= json_encode(array_values($selectedFeatures ?? [])) ?>;
    const f1 = selectedFeatures[0] || 'siswa';
    const f2 = selectedFeatures[1] || 'guru_l';
    const colors = ['#0d6efd','#198754','#dc3545','#fd7e14','#6f42c1','#20c997','#0dcaf0'];
    const ctx = document.getElementById('chartCluster');
    if (!ctx) return;
    const grouped = {};
    rows.forEach((r, i) => {
      const c = labels[i] ?? 0;
      if (!grouped[c]) grouped[c] = [];
      const x = parseFloat(r[f1] ?? 0);
      const y = parseFloat(r[f2] ?? 0);
      grouped[c].push({x, y, label: r['nama_sekolah']});
    });
    const datasets = Object.keys(grouped).map((k, idx) => ({
      label: 'C' + k,
      data: grouped[k],
      backgroundColor: colors[idx % colors.length]
    }));
    new Chart(ctx, { type: 'scatter', data: { datasets } });
  })();
  </script>
<?php elseif (!empty($ran)): ?>
  <div class="alert alert-info">Belum ada data atau fitur tidak dipilih. Silakan upload CSV dan pilih fitur kemudian klik Run.</div>
<?php endif; ?>


