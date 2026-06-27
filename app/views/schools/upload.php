<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h4 class="mb-3">Upload CSV Data Sekolah</h4>
        <?php if (!empty($success)): ?>
          <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($errors) && is_array($errors)): ?>
          <div class="alert alert-warning">
            <ul class="mb-0">
              <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" action="<?= base_url('School/upload') ?>">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">File CSV (pemisah ;)</label>
            <input type="file" name="csv" class="form-control" accept=".csv" required>
            <div class="form-text">Format kolom (urut): <strong>id_sekolah</strong>; <strong>kecamatan</strong>; <strong>nama_sekolah</strong>; <strong>jenjang</strong>; <strong>status</strong>; <strong>siswa</strong>; <strong>guru_l</strong>; <strong>guru_p</strong>. Gunakan pemisah <strong>;</strong>. Minimal wajib: kecamatan dan nama_sekolah (kolom lain boleh kosong).</div>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary" name="action" value="preview">Preview</button>
            <button class="btn btn-success" name="action" value="import">Import</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5>Contoh CSV</h5>
<pre class="small bg-light p-2">
id_sekolah;kecamatan;nama_sekolah;jenjang;status;siswa;guru_l;guru_p
001;TONDANO BARAT;SD INPRES MASARANG;SD;negeri;350;12;10
002;TONDANO BARAT;SD NEGERI 4 TONDANO;SD;negeri;420;15;13
</pre>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($previewRows) && is_array($previewRows)): ?>
  <div class="card mt-3">
    <div class="card-body">
      <h5 class="card-title">Preview (10 baris pertama)</h5>
      <div class="table-responsive">
        <table class="table table-sm table-bordered">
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
            <?php foreach ($previewRows as $r): ?>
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
      </div>
    </div>
  </div>
<?php endif; ?>


