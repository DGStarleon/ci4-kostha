<?= $this->include('layouts/header') ?>

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="col-12 text-center">
          <h1 class="m-0 fw-bold" style="color: var(--dark); font-size: 1.75rem;">Profil Perusahaan</h1>
          <ol class="breadcrumb justify-content-center mt-2 mb-0">
            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active">Profil Perusahaan</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      
      <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
          
          <!-- TOMBOL EDIT DI ATAS (BLOCK) -->
          <div class="mb-4 text-center">
            <?php 
              $editId = 1;
              if (!empty($profil)) {
                  if (isset($profil['id'])) $editId = $profil['id'];
                  elseif (is_array($profil) && isset($profil[0]['id'])) $editId = $profil[0]['id'];
              }
            ?>
          </div>


  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      
      <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
          
          <form action="/profil_perusahaan/update/<?= $profil['id'] ?>" method="post" enctype="multipart/form-data" autocomplete="off">
            <?= csrf_field() ?>
            
            <div class="card card-primary card-outline shadow-sm">
              
              <!-- Card Body: Form -->
              <div class="card-body">
                <div class="row g-4">
                  
                  <!-- KOLOM KIRI: Data Utama -->
                  <div class="col-md-6">
                    <h6 class="text-muted mb-3 pb-2 border-bottom"><i class="fas fa-building me-2"></i>Data Perusahaan</h6>
                    
                    <div class="form-group mb-3">
                      <label class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                      <input type="text" name="nama_perusahaan" class="form-control <?= $validation->hasError('nama_perusahaan')?'is-invalid':'' ?>" value="<?= old('nama_perusahaan',$profil['nama_perusahaan']) ?>" placeholder="Contoh: Hidayah Aulya Kost" required>
                      <?php if($validation->hasError('nama_perusahaan')): ?><div class="invalid-feedback"><?= $validation->getError('nama_perusahaan') ?></div><?php endif; ?>
                    </div>

                    <div class="form-group mb-3">
                      <label class="form-label">Deskripsi</label>
                      <textarea name="deskripsi" class="form-control <?= $validation->hasError('deskripsi')?'is-invalid':'' ?>" rows="3" placeholder="Deskripsi singkat tentang kost..."><?= old('deskripsi',$profil['deskripsi']) ?></textarea>
                      <?php if($validation->hasError('deskripsi')): ?><div class="invalid-feedback"><?= $validation->getError('deskripsi') ?></div><?php endif; ?>
                    </div>

                    <div class="form-group mb-3">
                      <label class="form-label">Visi</label>
                      <textarea name="visi" class="form-control <?= $validation->hasError('visi')?'is-invalid':'' ?>" rows="3" placeholder="Visi perusahaan..."><?= old('visi',$profil['visi']) ?></textarea>
                      <?php if($validation->hasError('visi')): ?><div class="invalid-feedback"><?= $validation->getError('visi') ?></div><?php endif; ?>
                    </div>

                    <div class="form-group mb-0">
                      <label class="form-label">Misi</label>
                      <textarea name="misi" class="form-control <?= $validation->hasError('misi')?'is-invalid':'' ?>" rows="3" placeholder="Pisahkan setiap poin dengan titik (.)"><?= old('misi',$profil['misi']) ?></textarea>
                      <small class="text-muted"><i class="fas fa-info-circle"></i> Pisahkan setiap poin misi dengan tanda titik (.)</small>
                      <?php if($validation->hasError('misi')): ?><div class="invalid-feedback"><?= $validation->getError('misi') ?></div><?php endif; ?>
                    </div>
                  </div>

                  <!-- KOLOM KANAN: Kontak & Logo -->
                  <div class="col-md-6">
                    <h6 class="text-muted mb-3 pb-2 border-bottom"><i class="fas fa-address-card me-2"></i>Kontak & Branding</h6>
                    
                    <div class="form-group mb-4">
                      <label class="form-label">Logo Perusahaan</label>
                      <input type="file" name="logo" class="form-control <?= $validation->hasError('logo')?'is-invalid':'' ?>" accept="image/*">
                      <small class="text-muted d-block mt-1 mb-2">Format: JPG, PNG, WebP. Maksimal 2MB.</small>
                      
                      <?php if(!empty($profil['logo'])): ?>
                        <div class="p-3 border rounded bg-light text-center mt-2">
                          <img src="<?= base_url('uploads/profil/'.$profil['logo']) ?>" class="img-thumbnail" style="max-height:100px;" alt="Logo Preview">
                          <p class="mt-2 mb-0 small text-muted">Logo saat ini</p>
                        </div>
                      <?php endif; ?>
                      <?php if($validation->hasError('logo')): ?><div class="invalid-feedback d-block"><?= $validation->getError('logo') ?></div><?php endif; ?>
                    </div>

                    <hr class="my-4">

                    <div class="form-group mb-3">
                      <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                      <textarea name="alamat" class="form-control <?= $validation->hasError('alamat')?'is-invalid':'' ?>" rows="3" placeholder="Jl. Contoh No.123, Kota, Provinsi" required><?= old('alamat',$profil['alamat']) ?></textarea>
                      <?php if($validation->hasError('alamat')): ?><div class="invalid-feedback"><?= $validation->getError('alamat') ?></div><?php endif; ?>
                    </div>

                    <div class="form-group mb-3">
                      <label class="form-label">Telepon / WhatsApp <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="fab fa-whatsapp"></i></span>
                        <input type="text" name="telepon" class="form-control <?= $validation->hasError('telepon')?'is-invalid':'' ?>" value="<?= old('telepon',$profil['telepon']) ?>" placeholder="08xxxxxxxxxx" required>
                      </div>
                      <?php if($validation->hasError('telepon')): ?><div class="invalid-feedback"><?= $validation->getError('telepon') ?></div><?php endif; ?>
                    </div>

                    <div class="form-group mb-0">
                      <label class="form-label">Email</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control <?= $validation->hasError('email')?'is-invalid':'' ?>" value="<?= old('email',$profil['email']) ?>" placeholder="email@contoh.com">
                      </div>
                      <?php if($validation->hasError('email')): ?><div class="invalid-feedback"><?= $validation->getError('email') ?></div><?php endif; ?>
                    </div>
                  </div>

                </div>
              </div>

              <!-- Card Footer: Tombol (Tengah) -->
              <div class="card-footer text-center border-top-0 pt-0">
                <button type="submit" class="btn btn-primary px-4">
                  <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
                <a href="/profil_perusahaan" class="btn btn-secondary px-4 ms-2">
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