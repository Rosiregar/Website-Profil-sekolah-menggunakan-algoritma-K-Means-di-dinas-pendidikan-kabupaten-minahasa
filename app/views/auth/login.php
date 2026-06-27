<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">
      <div class="card">
        <div class="card-body">
          <div class="app-brand justify-content-center">
            <a href="<?= base_url('Home/index') ?>" class="app-brand-link gap-2">
              <span class="app-brand-logo demo"><i class="bx bx-shield-alt-2 fs-3"></i></span>
              <span class="app-brand-text demo text-body fw-bolder">Profil Siswa</span>
            </a>
          </div>
          <h4 class="mb-2">Selamat datang! 👋</h4>
          <p class="mb-4">Silakan masuk untuk mengakses panel administrasi. (default akun)<br>Email: admin@admin.com<br>Password: admin</p>
          <?php if (!empty($error)): ?>
            <div class="alert alert-danger mb-3"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
          <form method="post" action="<?= base_url('Auth/login') ?>" class="mb-3" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" id="email" name="email" class="form-control" placeholder="admin@example.com" autofocus required>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <div class="input-group input-group-merge">
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" aria-describedby="password" required>
                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
              </div>
            </div>
            <div class="mb-3 d-grid">
              <button class="btn btn-primary d-grid w-100" type="submit">Masuk</button>
            </div>
          </form>
          <div class="text-center">
            <a href="<?= base_url('Home/index') ?>" class="btn btn-outline-secondary"><i class="bx bx-left-arrow-alt me-1"></i>Kembali ke Home</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


