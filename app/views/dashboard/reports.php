<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Laporan</h3>
</div>

<form class="row g-2 mb-3" method="get" action="<?= base_url('Reports/index') ?>">
  <div class="col-md-3">
    <label class="form-label">Kecamatan</label>
    <select class="form-select" name="kecamatan">
      <option value="">Semua</option>
      <?php foreach (($kecamatans ?? []) as $k): ?>
        <option value="<?= htmlspecialchars($k) ?>" <?= ($kecamatan??'')===$k?'selected':'' ?>><?= htmlspecialchars($k) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Cari Nama</label>
    <input type="text" class="form-control" name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Cari nama sekolah...">
  </div>
  <div class="col-md-3">
    <label class="form-label">Jenjang</label>
    <select class="form-select" name="jenjang">
      <option value="">Semua</option>
      <option value="SD" <?= ($jenjang??'')==='SD'?'selected':'' ?>>SD</option>
      <option value="SMP" <?= ($jenjang??'')==='SMP'?'selected':'' ?>>SMP</option>
      <option value="SMA" <?= ($jenjang??'')==='SMA'?'selected':'' ?>>SMA</option>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Status</label>
    <select class="form-select" name="status">
      <option value="">Semua</option>
      <option value="negeri" <?= ($status??'')==='negeri'?'selected':'' ?>>Negeri</option>
      <option value="swasta" <?= ($status??'')==='swasta'?'selected':'' ?>>Swasta</option>
    </select>
  </div>
  <div class="col-md-3 align-self-end d-flex gap-2">
    <button class="btn btn-primary">Filter</button>
    <a href="<?= base_url('Reports/exportCsv') ?>?kecamatan=<?= urlencode($kecamatan??'') ?>&jenjang=<?= urlencode($jenjang??'') ?>&status=<?= urlencode($status??'') ?>&q=<?= urlencode($q??'') ?>" class="btn btn-outline-primary">Export CSV</a>
    <button type="button" class="btn btn-outline-secondary" disabled>Export PDF</button>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped table-bordered table-sm">
    <thead>
      <tr>
        <th>ID Sekolah</th>
        <th>Kecamatan</th>
        <th>Nama Sekolah</th>
        <th>Jenjang</th>
        <th>Status</th>
        <th>Siswa</th>
        <th>Guru L</th>
        <th>Guru P</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach (($rows ?? []) as $r): ?>
        <tr>
          <td><?= htmlspecialchars((string)($r['id_sekolah'] ?? '')) ?></td>
          <td><?= htmlspecialchars($r['kecamatan']) ?></td>
          <td><?= htmlspecialchars($r['nama_sekolah']) ?></td>
          <td><?= htmlspecialchars((string)($r['jenjang'] ?? '')) ?></td>
          <td><?= htmlspecialchars((string)($r['status'] ?? '')) ?></td>
          <td><?= (int)($r['siswa'] ?? 0) ?></td>
          <td><?= (int)($r['guru_l'] ?? 0) ?></td>
          <td><?= (int)($r['guru_p'] ?? 0) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (empty($rows)): ?>
    <div class="alert alert-info">Tidak ada data untuk filter saat ini.</div>
  <?php endif; ?>
</div>


