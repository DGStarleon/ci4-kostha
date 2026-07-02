<?= $this->include('layouts/header') ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="col-12 text-center">
          <h1 class="m-0 fw-bold" style="color: var(--dark); font-size: 1.75rem;">Galeri Foto</h1>
          <ol class="breadcrumb justify-content-center mt-2 mb-0">
            <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item active">Galeri Foto</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
          
          <div class="mb-4 text-center">
            <a href="/galeri/create" class="btn btn-primary btn-lg px-5">
              <i class="fas fa-plus me-2"></i>Upload Foto Baru
            </a>
          </div>

          <div class="card card-primary card-outline shadow-sm">
            <div class="card-header bg-white">
              <h3 class="card-title mb-0 text-muted small"><i class="fas fa-images me-2"></i>Koleksi Foto</h3>
            </div>
            
            <div class="card-body">
              <?php if(!empty($galeri)): ?>
              <div class="row g-3">
                <?php foreach($galeri as $g): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                  <div class="card h-100 shadow-sm border-0">
                    <img src="<?= base_url('uploads/galeri/' . $g['gambar']) ?>" 
                         class="card-img-top" 
                         style="height: 180px; object-fit: cover;" 
                         alt="<?= esc($g['judul']) ?>"
                         onerror="this.src='https://via.placeholder.com/300x180?text=No+Image'">
                    <div class="card-body p-3 d-flex flex-column">
                      <h6 class="card-title mb-1 fw-bold"><?= esc($g['judul']) ?></h6>
                      <small class="text-muted small mb-3 flex-grow-1"><?= esc(substr($g['deskripsi'] ?? '', 0, 60)) ?><?= strlen($g['deskripsi'] ?? '') > 60 ? '...' : '' ?></small>
                      <div class="btn-group btn-group-sm w-100">
                        <a href="/galeri/edit/<?= $g['id'] ?>" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="/galeri/delete/<?= $g['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus foto ini?')"><i class="fas fa-trash"></i></a>
                      </div>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
              <?php else: ?>
              <div class="text-center py-5">
                <i class="fas fa-images fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-4">Belum ada foto galeri.</p>
                <a href="/galeri/create" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Upload Foto Pertama</a>
              </div>
              <?php endif; ?>
            </div>
            
            <div class="card-footer bg-white small text-muted">
              <i class="fas fa-info-circle me-1"></i> Total: <?= count($galeri ?? []) ?> foto
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>
<?= $this->include('layouts/footer') ?>