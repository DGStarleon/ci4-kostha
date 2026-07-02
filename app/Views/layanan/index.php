<?= $this->include('layouts/header') ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="col-12 text-center">
          <h1 class="m-0 fw-bold" style="color: var(--dark); font-size: 1.75rem;">Data Kamar</h1>
          <ol class="breadcrumb justify-content-center mt-2 mb-0">
            <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item active">Data Kamar</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      
      <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
          
          <!-- Tombol Tambah -->
          <div class="mb-4 text-center">
            <a href="/layanan/create" class="btn btn-primary btn-lg px-5">
              <i class="fas fa-plus me-2"></i>Tambah Kamar Baru
            </a>
          </div>

          <!-- Card Tabel -->
          <div class="card card-primary card-outline shadow-sm">
            
            <div class="card-header bg-white">
              <h3 class="card-title mb-0 text-muted small">
                <i class="fas fa-list me-2"></i>Daftar Kamar Tersedia
              </h3>
            </div>
            
            <div class="card-body p-0">
              
              <?php if(!empty($layanan)): ?>
              
              <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                  <thead class="bg-light">
                    <tr>
                      <th width="90" class="text-center">Foto</th>
                      <th>Nama Kamar</th>
                      <th>Harga</th>
                      <th width="100" class="text-center">Tipe</th>
                      <th>Deskripsi</th>
                      <th width="140" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($layanan as $k): ?>
                    <tr>
                      <td class="text-center align-middle">
                        <img src="<?= base_url('uploads/layanan/'.$k['gambar']) ?>" 
                             class="img-thumbnail rounded" 
                             style="width:70px; height:70px; object-fit:cover;" 
                             alt="<?= esc($k['nama_layanan']) ?>"
                             onerror="this.src='https://via.placeholder.com/70x70?text=No+Img'">
                      </td>
                      <td class="align-middle">
                        <strong><?= esc($k['nama_layanan']) ?></strong>
                      </td>
                      <td class="align-middle">
                        <span class="badge bg-info">Rp <?= number_format($k['harga'], 0, ',', '.') ?></span>
                      </td>
                      <td class="align-middle text-center">
                        <span class="badge <?= $k['tipe']=='bulanan'?'bg-success':'bg-warning' ?>">
                          <?= esc(ucfirst($k['tipe'])) ?>
                        </span>
                      </td>
                      <td class="align-middle text-muted small">
                        <?= esc(substr($k['deskripsi'], 0, 80)) ?><?= strlen($k['deskripsi']) > 80 ? '...' : '' ?>
                      </td>
                      <td class="align-middle text-center">
                        <div class="btn-group btn-group-sm" role="group">
                          <a href="/layanan/edit/<?= $k['id'] ?>" class="btn btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                          </a>
                          <a href="/layanan/delete/<?= $k['id'] ?>" 
                             class="btn btn-danger" 
                             title="Hapus"
                             onclick="return confirm('Yakin ingin menghapus kamar \"<?= esc($k['nama_layanan']) ?>\"?')">
                            <i class="fas fa-trash"></i>
                          </a>
                        </div>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              
              <?php else: ?>
              
              <!-- Empty State -->
              <div class="text-center py-5">
                <i class="fas fa-bed fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-4">Belum ada data kamar.</p>
                <a href="/layanan/create" class="btn btn-primary">
                  <i class="fas fa-plus me-2"></i>Tambah Kamar Pertama
                </a>
              </div>
              
              <?php endif; ?>
              
            </div>
            
            <!-- Footer Info -->
            <div class="card-footer bg-white small text-muted">
              <i class="fas fa-info-circle me-1"></i>
              Total: <?= count($layanan ?? []) ?> kamar
            </div>
            
          </div>

        </div>
      </div>

    </div>
  </section>

</div>
<!-- /.content-wrapper -->

<?= $this->include('layouts/footer') ?>