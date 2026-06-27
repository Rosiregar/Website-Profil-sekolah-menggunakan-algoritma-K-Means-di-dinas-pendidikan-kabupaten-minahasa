<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Dashboard</h3>
  <div>
    <a href="<?= base_url('School/upload') ?>" class="btn btn-success">Upload CSV</a>
    <a href="<?= base_url('School/index') ?>" class="btn btn-outline-primary">Kelola Data</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-3">
    <div class="card text-white" style="background:#1e3a8a">
      <div class="card-body">
        <div class="small">Total Sekolah</div>
        <div class="fs-3 fw-bold"><?= (int)($stats['total_sekolah'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white" style="background:#155e75">
      <div class="card-body">
        <div class="small">Total SD</div>
        <div class="fs-3 fw-bold"><?= (int)($stats['total_sd'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white" style="background:#064e3b;">
      <div class="card-body">
        <div class="small">Total SMP</div>
        <div class="fs-3 fw-bold"><?= (int)($stats['total_smp'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white" style="background:#0f766e;">
      <div class="card-body">
        <div class="small">Total SMA</div>
        <div class="fs-3 fw-bold"><?= (int)($stats['total_sma'] ?? 0) ?></div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-md-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="small text-muted">Total Guru</div>
        <div class="fs-4 fw-bold"><?= (int)($stats['total_guru'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="small text-muted">Total Siswa</div>
        <div class="fs-4 fw-bold"><?= isset($stats['total_siswa']) && $stats['total_siswa'] !== null ? (int)$stats['total_siswa'] : 'N/A' ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="small text-muted">Rasio Siswa/Guru</div>
        <?php $ratioSG = (isset($stats['total_siswa'],$stats['total_guru']) && $stats['total_siswa']!==null && ($stats['total_guru']??0)>0) ? round($stats['total_siswa']/$stats['total_guru'],2) : null; ?>
        <div class="fs-4 fw-bold"><?= $ratioSG!==null ? $ratioSG : 'N/A' ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="small text-muted">Rasio Siswa/Rombel</div>
        <?php $ratioSR = (isset($stats['total_siswa'],$stats['total_rombel']) && $stats['total_siswa']!==null && $stats['total_rombel']) ? round($stats['total_siswa']/$stats['total_rombel'],2) : null; ?>
        <div class="fs-4 fw-bold"><?= $ratioSR!==null ? $ratioSR : 'N/A' ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card mt-4">
  <div class="card-body">
    <h5 class="card-title">Distribusi Guru</h5>
    <canvas id="chartGuru" height="80"></canvas>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const ctx = document.getElementById('chartGuru');
  if (!ctx) return;
  const totalGuru = <?= (int)($stats['total_guru'] ?? 0) ?>;
  const totalSekolah = <?= (int)($stats['total_sekolah'] ?? 0) ?>;
  const avg = totalSekolah ? (totalGuru / totalSekolah) : 0;
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Total Guru', 'Rata-rata per Sekolah'],
      datasets: [{
        label: 'Guru',
        data: [totalGuru, avg],
        backgroundColor: ['#0d6efd', '#198754']
      }]
    }
  });
});
</script>


