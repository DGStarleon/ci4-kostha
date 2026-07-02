<?= $this->include('layouts/header') ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="col-12 text-center">
          <h1 class="m-0 fw-bold" style="color: var(--dark); font-size: 1.75rem;">Edit Foto</h1>
          <ol class="breadcrumb justify-content-center mt-2 mb-0">
            <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/galeri">Galeri</a></li>
            <li class="breadcrumb-item active">Edit</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
          <form action="/galeri/update/<?= $galeri['id'] ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="card card-primary card-outline shadow-sm">
              <div class="card-body">
                
                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Judul Foto <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-heading"></i></span>
                    <input type="text" name="judul" class="form-control" value="<?= old('judul', $galeri['judul']) ?>" required>
                  </div>
                </div>

                <div class="form-group mb-4">
                  <label class="form-label fw-bold">Deskripsi</label>
                  <textarea name="deskripsi" class="form-control" rows="3"><?= old('deskripsi', $galeri['deskripsi']) ?></textarea>
                </div>

                <div class="form-group mb-0">
                  <label class="form-label fw-bold">Ganti Foto</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-image"></i></span>
                    <input type="file" name="gambar" class="form-control" accept="image/*" id="gambarInput">
                  </div>
                  <small class="text-muted d-block mt-2">Kosongkan jika tidak ingin mengganti.</small>
                  
                  <?php if(!empty($galeri['gambar'])): ?>
                    <div class="mt-3 p-2 border rounded bg-light text-center">
                      <img src="<?= base_url('uploads/galeri/'.$galeri['gambar']) ?>" class="img-thumbnail" style="max-height:150px;">
                      <p class="mt-2 mb-0 small text-muted">Foto Saat Ini</p>
                    </div>
                  <?php endif; ?>
                </div>

              </div>
              <div class="card-footer text-center border-top-0 pt-0">
                <button type="submit" class="btn btn-primary px-5"><i class="fas fa-save me-2"></i>Update Foto</button>
                <a href="/galeri" class="btn btn-secondary px-4 ms-2"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
<?= $this->include('layouts/footer') ?>

<script>
  document.getElementById('gambarInput')?.addEventListener('change', function(e) {
    const preview = document.getElementById('gambarPreview');
    if (this.files && this.files[0]) preview.src = URL.createObjectURL(this.files[0]);
  });
</script>