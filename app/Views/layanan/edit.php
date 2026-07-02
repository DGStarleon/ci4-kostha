<?= $this->include('layouts/header') ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="col-12 text-center">
          <h1 class="m-0 fw-bold" style="color: var(--dark); font-size: 1.75rem;">Edit Kamar</h1>
          <ol class="breadcrumb justify-content-center mt-2 mb-0">
            <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/layanan">Data Kamar</a></li>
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
          
          <form action="/layanan/update/<?= $layanan['id'] ?>" method="post" enctype="multipart/form-data" autocomplete="off">
            <?= csrf_field() ?>
            
            <div class="card card-primary card-outline shadow-sm">
              
              <div class="card-body">
                
                <!-- Nama Kamar -->
                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Nama Kamar <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-bed"></i></span>
                    <input type="text" name="nama_layanan" class="form-control <?= isset($validation) && $validation->hasError('nama_layanan') ? 'is-invalid' : '' ?>" value="<?= old('nama_layanan', $layanan['nama_layanan']) ?>" placeholder="Contoh: Superior Room" required autofocus>
                  </div>
                  <?php if (isset($validation) && $validation->hasError('nama_layanan')): ?>
                    <div class="invalid-feedback"><?= $validation->getError('nama_layanan') ?></div>
                  <?php endif; ?>
                </div>

                <!-- Harga -->
                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Harga Per Bulan (Rp) <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                    <input type="number" name="harga" class="form-control <?= isset($validation) && $validation->hasError('harga') ? 'is-invalid' : '' ?>" value="<?= old('harga', $layanan['harga']) ?>" placeholder="Contoh: 1500000" required>
                  </div>
                  <?php if (isset($validation) && $validation->hasError('harga')): ?>
                    <div class="invalid-feedback"><?= $validation->getError('harga') ?></div>
                  <?php endif; ?>
                </div>

                <!-- Tipe Sewa -->
                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Tipe Sewa <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                    <!-- Bootstrap 5 menggunakan form-select untuk dropdown -->
                    <select name="tipe" class="form-select <?= isset($validation) && $validation->hasError('tipe') ? 'is-invalid' : '' ?>" required>
                      <option value="">Pilih Tipe</option>
                      <option value="bulanan" <?= (old('tipe', $layanan['tipe'])=='bulanan')?'selected':'' ?>>Bulanan</option>
                      <option value="harian" <?= (old('tipe', $layanan['tipe'])=='harian')?'selected':'' ?>>Harian</option>
                    </select>
                  </div>
                  <?php if (isset($validation) && $validation->hasError('tipe')): ?>
                    <div class="invalid-feedback"><?= $validation->getError('tipe') ?></div>
                  <?php endif; ?>
                </div>

                <!-- Deskripsi -->
                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Deskripsi / Fasilitas <span class="text-danger">*</span></label>
                  <textarea name="deskripsi" class="form-control <?= isset($validation) && $validation->hasError('deskripsi') ? 'is-invalid' : '' ?>" rows="4" placeholder="Contoh: AC, Kamar Mandi Dalam, WiFi" required><?= old('deskripsi', $layanan['deskripsi']) ?></textarea>
                  <?php if (isset($validation) && $validation->hasError('deskripsi')): ?>
                    <div class="invalid-feedback"><?= $validation->getError('deskripsi') ?></div>
                  <?php endif; ?>
                </div>

                <!-- Upload Gambar -->
                <div class="form-group mb-0">
                  <label class="form-label fw-bold">Ganti Foto Kamar</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-image"></i></span>
                    <input type="file" name="gambar" class="form-control <?= isset($validation) && $validation->hasError('gambar') ? 'is-invalid' : '' ?>" accept="image/*" id="gambarInput">
                  </div>
                  <?php if (isset($validation) && $validation->hasError('gambar')): ?>
                    <div class="invalid-feedback"><?= $validation->getError('gambar') ?></div>
                  <?php endif; ?>
                  <small class="text-muted d-block mt-2">Kosongkan jika tidak ingin mengganti foto.</small>
                  
                  <!-- Preview Foto Lama -->
                  <?php if(!empty($layanan['gambar'])): ?>
                    <div class="mt-3 p-2 border rounded bg-light text-center" id="previewContainer">
                      <img id="gambarPreview" src="<?= base_url('uploads/layanan/'.$layanan['gambar']) ?>" class="img-thumbnail" style="max-height:150px; max-width: 100%;" alt="Foto Saat Ini">
                      <p class="mt-2 mb-0 small text-muted">Foto Saat Ini</p>
                    </div>
                  <?php endif; ?>
                </div>

              </div>

              <!-- Footer -->
              <div class="card-footer text-center border-top-0 pt-0">
                <button type="submit" class="btn btn-primary px-5">
                  <i class="fas fa-save me-2"></i>Update Kamar
                </button>
                <a href="/layanan" class="btn btn-secondary px-4 ms-2">
                  <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
              </div>

            </div>
          </form>

        </div>
      </div>

    </div>
  </section>

</div>
<!-- /.content-wrapper -->

<?= $this->include('layouts/footer') ?>

<!-- Script Preview -->
<script>
  document.getElementById('gambarInput')?.addEventListener('change', function(e) {
    const preview = document.getElementById('gambarPreview');
    // Tambahkan pengecekan preview !== null agar tidak error saat foto lama kosong
    if (this.files && this.files[0] && preview) {
      preview.src = URL.createObjectURL(this.files[0]);
    }
  });
</script>