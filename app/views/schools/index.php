<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Data Sekolah</h3>
  <div>
    <a href="<?= base_url('../assets/sample/sample_sekolah.csv') ?>" class="btn btn-outline-secondary me-2" download>
      <i class="bi bi-download me-1"></i>Template CSV (;)
    </a>
    <a href="<?= base_url('School/upload') ?>" class="btn btn-success">Upload CSV</a>
  </div>
</div>

<form class="row g-2 mb-3" method="get" action="<?= base_url('School/index') ?>">
  <div class="col-md-4">
    <input type="text" class="form-control" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Cari nama sekolah...">
  </div>
  <div class="col-md-4">
    <select name="kecamatan" class="form-select">
      <option value="">Semua Kecamatan</option>
      <?php foreach ($kecamatans as $kec): ?>
        <option value="<?= htmlspecialchars($kec) ?>" <?= $kecamatan===$kec?'selected':'' ?>><?= htmlspecialchars($kec) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-4">
    <button class="btn btn-primary">Filter</button>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>ID SEKOLAH</th>
        <th>KECAMATAN</th>
        <th>NAMA SEKOLAH</th>
        <th>JENJANG</th>
        <th>STATUS</th>
        <th>SISWA</th>
        <th>GURU L</th>
        <th>GURU P</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($schools as $s): ?>
        <tr>
          <td><?= htmlspecialchars((string)($s['id_sekolah'] ?? '')) ?></td>
          <td><?= htmlspecialchars($s['kecamatan']) ?></td>
          <td><?= htmlspecialchars($s['nama_sekolah']) ?></td>
          <td><?= htmlspecialchars((string)($s['jenjang'] ?? '')) ?></td>
          <td><?= htmlspecialchars((string)($s['status'] ?? '')) ?></td>
          <td><?= (int)($s['siswa'] ?? 0) ?></td>
          <td><?= (int)($s['guru_l'] ?? 0) ?></td>
          <td><?= (int)($s['guru_p'] ?? 0) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (empty($schools)): ?>
    <div class="alert alert-info">Belum ada data. Silakan upload CSV.</div>
  <?php endif; ?>
</div>


