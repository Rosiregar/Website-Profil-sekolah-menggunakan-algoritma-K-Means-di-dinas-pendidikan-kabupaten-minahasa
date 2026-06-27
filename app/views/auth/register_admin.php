<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-3">Tambah Admin</h4>
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post" action="<?= base_url('Auth/registerAdmin') ?>">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" placeholder="Nama Admin" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="admin@example.com" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password (plaintext)</label>
            <input type="text" name="password" class="form-control" placeholder="admin123" required>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Simpan Admin</button>
            <a href="<?= base_url('Auth/login') ?>" class="btn btn-secondary">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


