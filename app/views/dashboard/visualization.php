<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Visualisasi</h3>
</div>

<form class="row g-2 mb-3" method="get" action="<?= base_url('Visualization/index') ?>">
  <div class="col-md-3">
    <label class="form-label">Fitur X</label>
    <select name="x" class="form-select">
      <?php foreach (($features ?? []) as $f): ?>
        <option value="<?= htmlspecialchars($f) ?>" <?= ($x ?? '')===$f?'selected':'' ?>><?= htmlspecialchars(strtoupper(str_replace('_',' ',$f))) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Fitur Y</label>
    <select name="y" class="form-select">
      <?php foreach (($features ?? []) as $f): ?>
        <option value="<?= htmlspecialchars($f) ?>" <?= ($y ?? '')===$f?'selected':'' ?>><?= htmlspecialchars(strtoupper(str_replace('_',' ',$f))) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2 align-self-end">
    <button class="btn btn-primary w-100">Terapkan</button>
  </div>
</form>

<div class="row g-3">
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Scatter</h5>
        <canvas id="chartScatter" height="120"></canvas>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="card-title">Distribusi per Kecamatan</h6>
        <div class="table-responsive">
          <table class="table table-bordered table-sm mb-0">
            <thead><tr><th>Kecamatan</th><th>Jumlah</th></tr></thead>
            <tbody>
              <?php foreach (($byKec ?? []) as $r): ?>
                <tr><td><?= htmlspecialchars($r['kecamatan']) ?></td><td><?= (int)$r['jumlah'] ?></td></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <h6 class="card-title">Distribusi per Jenjang</h6>
        <div class="table-responsive">
          <table class="table table-bordered table-sm mb-0">
            <thead><tr><th>Jenjang</th><th>Jumlah</th></tr></thead>
            <tbody>
              <?php foreach (($byJenjang ?? []) as $r): ?>
                <tr><td><?= htmlspecialchars($r['jenjang'] ?? '-') ?></td><td><?= (int)$r['jumlah'] ?></td></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const rows = <?= json_encode(array_values($rows ?? [])) ?>;
  const xKey = <?= json_encode((string)($x ?? 'siswa')) ?>;
  const yKey = <?= json_encode((string)($y ?? 'guru_l')) ?>;
  const data = rows.map(r => ({ x: parseFloat(r[xKey] || 0), y: parseFloat(r[yKey] || 0), label: r['nama_sekolah'] }));
  const ctx = document.getElementById('chartScatter');
  if (!ctx) return;
  new Chart(ctx, { type: 'scatter', data: { datasets: [{ label: xKey.toUpperCase()+' vs '+yKey.toUpperCase(), data }] }, options: { plugins: { tooltip: { callbacks: { label: (ctx) => `${ctx.raw.label}: (${ctx.raw.x}, ${ctx.raw.y})` } } } } });
});
</script>


