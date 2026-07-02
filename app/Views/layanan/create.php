<?= $this->include('layouts/header') ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="col-12 text-center">
          <h1 class="m-0 fw-bold" style="color: var(--dark); font-size: 1.75rem;">Tambah Kamar Baru</h1>
          <ol class="breadcrumb justify-content-center mt-2 mb-0">
            <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/layanan">Data Kamar</a></li>
            <li class="breadcrumb-item active">Tambah</li>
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
          
          <form action="/layanan/store" method="post" enctype="multipart/form-data" autocomplete="off">
            <?= csrf_field() ?>
            
            <div class="card card-primary card-outline shadow-sm">
              
              <div class="card-body">
                
                <!-- Nama Kamar -->
                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Nama Kamar <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-bed"></i></span>
                    <!-- Dibersihkan dari kode $validation -->
                    <input type="text" name="nama_layanan" class="form-control" value="<?= old('nama_layanan') ?>" placeholder="Contoh: Superior Room" required autofocus>
                  </div>
                </div>

                <!-- Harga -->
                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Harga Per Bulan (Rp) <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                    <!-- Dibersihkan dari kode $validation -->
                    <input type="number" name="harga" class="form-control" value="<?= old('harga') ?>" placeholder="Contoh: 1500000" required>
                  </div>
                  <small class="text-muted"><i class="fas fa-info-circle"></i> Masukkan angka saja</small>
                </div>

                <!-- Tipe Sewa -->
                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Tipe Sewa <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                    <!-- Dibersihkan dari kode $validation -->
                    <select name="tipe" class="form-control" required>
                      <option value="">Pilih Tipe</option>
                      <option value="bulanan" <?= old('tipe')=='bulanan'?'selected':'' ?>>Bulanan</option>
                      <option value="harian" <?= old('tipe')=='harian'?'selected':'' ?>>Harian</option>
                    </select>
                  </div>
                </div>

                <!-- Deskripsi -->
                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Deskripsi / Fasilitas <span class="text-danger">*</span></label>
                  <!-- Dibersihkan dari kode $validation -->
                  <textarea name="deskripsi" class="form-control" rows="4" placeholder="Contoh: AC, Kamar Mandi Dalam, WiFi" required><?= old('deskripsi') ?></textarea>
                  <small class="text-muted"><i class="fas fa-lightbulb"></i> Pisahkan fasilitas dengan koma</small>
                </div>

                <!-- Upload Gambar -->
                <div class="form-group mb-0">
                  <label class="form-label fw-bold">Foto Kamar <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-image"></i></span>
                    <!-- Dibersihkan dari kode $validation -->
                    <input type="file" name="gambar" class="form-control" accept="image/*" id="gambarInput" required>
                  </div>
                  <small class="text-muted d-block mt-2">Format: JPG, PNG, WebP. Maksimal 2MB.</small>
                  
                  <!-- Preview -->
                  <div class="mt-3" id="previewContainer" style="display: none;">
                    <div class="p-2 border rounded bg-light text-center">
                      <img id="gambarPreview" src="" class="img-thumbnail" style="max-height:200px; max-width: 100%;" alt="Preview">
                    </div>
                  </div>
                </div>

              </div>

              <!-- Footer -->
              <div class="card-footer text-center border-top-0 pt-0">
                <button type="submit" class="btn btn-primary px-5">
                  <i class="fas fa-save me-2"></i>Simpan Kamar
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

<!-- Script Preview Gambar -->
<script>
  document.getElementById('gambarInput').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('previewContainer');
    const preview = document.getElementById('gambarPreview');
    
    if (this.files && this.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        previewContainer.style.display = 'block';
      }
      reader.readAsDataURL(this.files[0]);
    } else {
      previewContainer.style.display = 'none';
    }
  });
</script>