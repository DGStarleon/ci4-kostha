<?= $this->include('layouts/header') ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  
  <!-- Content Header (Judul Tengah) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="col-12 text-center">
          <h1 class="m-0 fw-bold" style="color: var(--dark); font-size: 1.75rem;">Pesan Masuk</h1>
          <ol class="breadcrumb justify-content-center mt-2 mb-0">
            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active">Pesan Kontak</li>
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
          
          <div class="card card-primary card-outline shadow-sm">
            
            <div class="card-header bg-white">
              <h3 class="card-title mb-0 text-muted small">
                <i class="fas fa-inbox me-2"></i>Daftar Pesan Masuk (<?= count($pesan ?? []) ?>)
              </h3>
            </div>
            
            <div class="card-body p-0">
              
              <?php if(!empty($pesan)): ?>
              
              <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                  <thead class="bg-light">
                    <tr>
                      <th width="50" class="text-center">#</th>
                      <th>Nama Pengirim</th>
                      <th>Email</th>
                      <th>Pesan</th>
                      <th width="130" class="text-center">Tanggal</th>
                      <th width="80" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no=1; foreach($pesan as $p): ?>
                    <tr>
                      <td class="text-center align-middle"><?= $no++ ?></td>
                      <td class="align-middle"><strong><?= esc($p['nama']) ?></strong></td>
                      <td class="align-middle">
                        <a href="mailto:<?= esc($p['email']) ?>" class="text-decoration-none"><?= esc($p['email']) ?></a>
                      </td>
                      <td class="align-middle text-muted small">
                        <?= esc(substr($p['pesan'], 0, 80)) ?><?= strlen($p['pesan']) > 80 ? '...' : '' ?>
                      </td>
                      <td class="align-middle text-center">
                        <small class="text-muted"><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></small>
                      </td>
                      <td class="align-middle text-center">
                        <a href="/kontak_pesan/delete/<?= $p['id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus pesan dari \"<?= esc($p['nama']) ?>\"?')">
                          <i class="fas fa-trash"></i>
                        </a>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              
              <?php else: ?>
              
              <!-- Empty State Sederhana -->
              <div class="text-center py-5">
                <i class="fas fa-envelope-open-text fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-4">Belum ada pesan masuk.</p>
              </div>
              
              <?php endif; ?>
              
            </div>
            
            <!-- Card Footer: Info -->
            <div class="card-footer bg-white small text-muted">
              <i class="fas fa-info-circle me-1"></i>
              Menampilkan <?= count($pesan ?? []) ?> pesan • Klik hapus untuk menghapus pesan
            </div>
            
          </div>

        </div>
      </div>

    </div>
  </section>
  <!-- /.content -->

</div>
<!-- /.content-wrapper -->

<?= $this->include('layouts/footer') ?>