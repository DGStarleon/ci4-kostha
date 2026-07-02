<?= $this->include('layouts/header') ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  
  <!-- Content Header (Judul Tengah) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="col-12 text-center">
          <h1 class="m-0 fw-bold" style="color: var(--dark); font-size: 1.75rem;">Edit User Admin</h1>
          <ol class="breadcrumb justify-content-center mt-2 mb-0">
            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/user_admin" class="text-decoration-none">User Admin</a></li>
            <li class="breadcrumb-item active">Edit</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      
      <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
          
          <form action="/user_admin/update/<?= $user['id'] ?>" method="post" autocomplete="off">
            <?= csrf_field() ?>
            
            <div class="card card-primary card-outline shadow-sm">
              
              <!-- Card Body: Form -->
              <div class="card-body">
                
                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="nama_lengkap" class="form-control <?= $validation->hasError('nama_lengkap')?'is-invalid':'' ?>" value="<?= old('nama_lengkap', $user['nama_lengkap']) ?>" placeholder="Contoh: Budi Santoso" required>
                  </div>
                  <?php if($validation->hasError('nama_lengkap')): ?><div class="invalid-feedback"><?= $validation->getError('nama_lengkap') ?></div><?php endif; ?>
                </div>

                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Username <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-at"></i></span>
                    <input type="text" name="username" class="form-control <?= $validation->hasError('username')?'is-invalid':'' ?>" value="<?= old('username', $user['username']) ?>" placeholder="Contoh: budi.admin" required>
                  </div>
                  <?php if($validation->hasError('username')): ?><div class="invalid-feedback"><?= $validation->getError('username') ?></div><?php endif; ?>
                  <small class="text-muted"><i class="fas fa-info-circle"></i> Username digunakan untuk login</small>
                </div>

                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Password</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control <?= $validation->hasError('password')?'is-invalid':'' ?>" placeholder="Biarkan kosong jika tidak ingin mengubah">
                  </div>
                  <?php if($validation->hasError('password')): ?><div class="invalid-feedback"><?= $validation->getError('password') ?></div><?php endif; ?>
                  <small class="text-muted"><i class="fas fa-key"></i> Kosongkan jika tidak ingin mengubah password</small>
                </div>

                <div class="form-group mb-0">
                  <label class="form-label fw-bold">Role / Hak Akses <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                    <select name="role" class="form-control <?= $validation->hasError('role')?'is-invalid':'' ?>" required>
                      <option value="">Pilih Role</option>
                      <option value="admin" <?= ($user['role'] == 'admin' || old('role') == 'admin') ? 'selected' : '' ?>>Administrator</option>
                      <option value="kasir" <?= ($user['role'] == 'kasir' || old('role') == 'kasir') ? 'selected' : '' ?>>Kasir</option>
                      <option value="pemilik" <?= ($user['role'] == 'pemilik' || old('role') == 'pemilik') ? 'selected' : '' ?>>Pemilik</option>
                    </select>
                  </div>
                  <?php if($validation->hasError('role')): ?><div class="invalid-feedback"><?= $validation->getError('role') ?></div><?php endif; ?>
                </div>

              </div>

              <!-- Card Footer: Tombol (Tengah) -->
              <div class="card-footer text-center border-top-0 pt-0">
                <button type="submit" class="btn btn-primary px-5">
                  <i class="fas fa-save me-2"></i>Update User
                </button>
                <a href="/user_admin" class="btn btn-secondary px-4 ms-2">
                  <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
              </div>

            </div>
          </form>

        </div>
      </div>

    </div>
  </section>
  <!-- /.content -->

</div>
<!-- /.content-wrapper -->

<?= $this->include('layouts/footer') ?>