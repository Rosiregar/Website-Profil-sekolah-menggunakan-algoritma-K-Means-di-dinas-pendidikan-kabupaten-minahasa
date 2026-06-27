<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Pengguna</h3>
  <div class="d-flex gap-2">
    <a href="<?= base_url('Users/create') ?>" class="btn btn-success"><i class="bi bi-person-plus me-1"></i>Tambah Pengguna</a>
  </div>
</div>

<?php if (!empty($_GET['created'])): ?>
  <div class="alert alert-success">Pengguna berhasil ditambahkan.</div>
<?php endif; ?>

<div class="table-responsive">
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Peran (RBAC)</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach (($users ?? []) as $u): ?>
        <tr>
          <td><?= (int)$u['id'] ?></td>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><span class="badge bg-secondary">admin</span></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (empty($users)): ?>
    <div class="alert alert-info">Belum ada pengguna.</div>
  <?php endif; ?>
</div>

<div class="alert alert-warning mt-3">Placeholder RBAC: untuk peran selain admin, perlu kolom role pada tabel users.</div>


