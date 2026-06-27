<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Tambah Pengguna</h3>
  <div>
    <a class="btn btn-outline-secondary" href="<?= base_url('Users/index') ?>"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
  </div>
</div>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= base_url('Users/create') ?>">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Nama</label>
          <input type="text" class="form-control" name="name" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Password</label>
          <input type="text" class="form-control" name="password" required>
        </div>
      </div>
      <div class="mt-3">
        <button class="btn btn-success"><i class="bi bi-check2 me-1"></i>Simpan</button>
      </div>
    </form>
  </div>
  </div>


