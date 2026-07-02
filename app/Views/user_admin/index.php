<?= $this->include('layouts/header') ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  
  <!-- Content Header (Judul Tengah) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="col-12 text-center">
          <h1 class="m-0 fw-bold" style="color: var(--dark); font-size: 1.75rem;">User Admin</h1>
          <ol class="breadcrumb justify-content-center mt-2 mb-0">
            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active">User Admin</li>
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
          
          <!-- TOMBOL TAMBAH DI ATAS -->
          <div class="mb-4 text-center">
            <a href="/user_admin/create" class="btn btn-primary btn-lg px-5">
              <i class="fas fa-user-plus me-2"></i>Tambah User Baru
            </a>
          </div>

          <!-- CARD TABEL -->
          <div class="card card-primary card-outline shadow-sm">
            
            <div class="card-header bg-white">
              <h3 class="card-title mb-0 text-muted small">
                <i class="fas fa-users-cog me-2"></i>Daftar User Admin
              </h3>
            </div>
            
            <div class="card-body p-0">
              
              <?php if(!empty($users)): ?>
              
              <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                  <thead class="bg-light">
                    <tr>
                      <th>Nama Lengkap</th>
                      <th>Username</th>
                      <th class="text-center">Role</th>
                      <th width="150" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($users as $u): ?>
                    <tr>
                      <td class="align-middle"><strong><?= esc($u['nama_lengkap']) ?></strong></td>
                      <td class="align-middle"><code class="bg-light px-2 py-1 rounded"><?= esc($u['username']) ?></code></td>
                      <td class="align-middle text-center">
                        <?php 
                          $roleClass = match($u['role']) {
                            'admin' => 'danger',
                            'kasir' => 'info',
                            'pemilik' => 'success',
                            default => 'secondary'
                          };
                        ?>
                        <span class="badge badge-<?= $roleClass ?> px-3 py-2">
                          <?= esc(ucfirst($u['role'])) ?>
                        </span>
                      </td>
                      <td class="align-middle text-center">
                        <div class="btn-group btn-group-sm" role="group">
                          <a href="/user_admin/edit/<?= $u['id'] ?>" class="btn btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                          </a>
                          <a href="/user_admin/delete/<?= $u['id'] ?>" 
                             class="btn btn-danger" 
                             title="Hapus"
                             onclick="return confirm('Yakin ingin menghapus user \"<?= esc($u['username']) ?>\"? Tindakan ini tidak dapat dibatalkan.')">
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
              
              <!-- Empty State Sederhana -->
              <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-4">Belum ada user admin.</p>
                <a href="/user_admin/create" class="btn btn-primary">
                  <i class="fas fa-user-plus me-2"></i>Buat User Pertama
                </a>
              </div>
              
              <?php endif; ?>
              
            </div>
            
            <!-- Card Footer: Info -->
            <div class="card-footer bg-white small text-muted">
              <i class="fas fa-info-circle me-1"></i>
              Total: <?= count($users ?? []) ?> user • Role: Admin (Merah), Kasir (Biru), Pemilik (Hijau)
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