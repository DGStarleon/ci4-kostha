<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin - <?= isset($profil['nama_perusahaan']) ? esc($profil['nama_perusahaan']) : 'Hidayah Aulya Kost' ?></title>
  
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600&display=swap">
  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    .login-logo b { color: #6B4C9A; }
    .login-logo span { color: #D4AF37; }
    .btn-primary { 
      background: linear-gradient(135deg, #6B4C9A, #4A3366); 
      border: none; 
      font-weight: 600;
    }
    .btn-primary:hover { 
      background: linear-gradient(135deg, #4A3366, #6B4C9A); 
      transform: translateY(-2px);
      box-shadow: 0 5px 20px rgba(107,76,154,0.4);
    }
    .input-group-text { background: #f8f9fa; border-right: none; }
    .form-control:focus { 
      border-color: #6B4C9A; 
      box-shadow: 0 0 0 0.2rem rgba(107,76,154,0.25); 
    }
    .password-toggle { 
      position: absolute; 
      right: 10px; 
      top: 50%; 
      transform: translateY(-50%); 
      cursor: pointer; 
      color: #6c757d; 
      z-index: 10;
    }
    .password-toggle:hover { color: #6B4C9A; }
  </style>
</head>
<body class="hold-transition login-page bg-light">

<div class="login-box">
  <!-- Logo -->
  <div class="login-logo text-center mb-4">
    <a href="/">
      <b>Hidayah Aulya</b> <span>Kost</span>
    </a>
  </div>

  <!-- Card -->
  <div class="card card-outline card-primary shadow">
    <div class="card-body login-card-body">
      <p class="login-box-msg mb-4">Silakan login untuk melanjutkan</p>

      <!-- Flash Error -->
      <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-2"></i>
          <?= session()->getFlashdata('error') ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Validation Errors -->
      <?php if(isset($validation) && $validation->getErrors()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-2"></i>
          <ul class="mb-0 ps-3">
            <?php foreach($validation->getErrors() as $error): ?>
              <li><?= esc($error) ?></li>
            <?php endforeach; ?>
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Login Form -->
      <form action="/login/process" method="post" id="loginForm">
        <?= csrf_field() ?>
        
        <!-- Username/Email -->
        <div class="input-group mb-3">
          <input type="text" 
                 name="username" 
                 class="form-control <?= isset($validation) && $validation->hasError('username') ? 'is-invalid' : '' ?>" 
                 placeholder="Username atau Email" 
                 value="<?= old('username') ?>" 
                 required 
                 autofocus>
          <div class="input-group-append">
            <span class="input-group-text"><i class="fas fa-user"></i></span>
          </div>
          <?php if(isset($validation) && $validation->hasError('username')): ?>
            <div class="invalid-feedback"><?= esc($validation->getError('username')) ?></div>
          <?php endif; ?>
        </div>

        <!-- Password -->
        <div class="input-group mb-3 position-relative">
          <input type="password" 
                 name="password" 
                 id="password"
                 class="form-control <?= isset($validation) && $validation->hasError('password') ? 'is-invalid' : '' ?>" 
                 placeholder="Password" 
                 required>
          <div class="input-group-append">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
          </div>
          <span class="password-toggle" onclick="togglePassword()">
            <i class="fas fa-eye" id="toggleIcon"></i>
          </span>
          <?php if(isset($validation) && $validation->hasError('password')): ?>
            <div class="invalid-feedback"><?= esc($validation->getError('password')) ?></div>
          <?php endif; ?>
        </div>

        <!-- Remember & Forgot -->
        <div class="row mb-3">
          <div class="col-6">
            <div class="icheck-primary">
              <input type="checkbox" name="remember" id="remember" value="1">
              <label for="remember" class="small text-muted">Ingat saya</label>
            </div>
          </div>

        </div>

        <!-- Submit Button -->
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block w-100" id="btnSubmit">
              <i class="fas fa-sign-in-alt me-2"></i>Masuk
            </button>
          </div>
        </div>
      </form>

      <!-- Divider -->
      <div class="text-center my-3">
        <span class="text-muted small">— Atau kembali ke —</span>
      </div>

      <!-- Back to Home -->
      <div class="text-center">
        <a href="/" class="text-decoration-none">
          <i class="fas fa-arrow-left me-1"></i>Kembali ke Beranda
        </a>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <p class="text-center text-muted small mt-4">
    &copy; <?= date('Y') ?> <?= isset($profil['nama_perusahaan']) ? esc($profil['nama_perusahaan']) : 'Hidayah Aulya Kost' ?>. All Rights Reserved.
  </p>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
<script>
  // Toggle Password Visibility
  function togglePassword() {
    const password = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');
    if (password.type === 'password') {
      password.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      password.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  }

  // Prevent double submit
  document.getElementById('loginForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('btnSubmit');
    if (btn.disabled) {
      e.preventDefault();
      return;
    }
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
  });
</script>
</body>
</html>