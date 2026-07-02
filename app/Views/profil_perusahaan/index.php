<?= $this->include('layouts/header') ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  
  <!-- Content Header (Judul Tengah) -->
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
          
          <!-- ✅ TOMBOL EDIT DI ATAS (BLOCK - MENONJOL) -->
          <div class="mb-4 text-center">
            <?php 
              // Ambil ID dengan aman (handle array flat, nested, atau kosong)
              $editId = 1;
              if (!empty($profil)) {
                  if (isset($profil['id'])) {
                      $editId = $profil['id'];
                  } elseif (is_array($profil) && isset($profil[0]['id'])) {
                      $editId = $profil[0]['id'];
                  }
              }
            ?>
            <a href="<?= base_url('profil_perusahaan/edit/' . $editId) ?>" class="btn btn-primary btn-lg px-5 shadow-sm">
              <i class="fas fa-edit me-2"></i>Edit Profil Perusahaan
            </a>
          </div>

          <!-- CARD PROFIL -->
          <div class="card card-primary card-outline shadow-sm">
            <div class="card-header bg-white border-bottom-0 pb-0">
              <h3 class="card-title text-center w-100 text-muted small">
                <i class="fas fa-building me-2"></i>Detail Informasi
              </h3>
            </div>
            
            <div class="card-body pt-0">
              <?php 
                // Normalisasi data profil - handle berbagai struktur array
                $dataProfil = null;
                if ($profil) {
                  if (isset($profil['nama_perusahaan'])) {
                    $dataProfil = $profil;
                  } elseif (is_array($profil) && count($profil) > 0) {
                    $firstKey = array_key_first($profil);
                    $dataProfil = $profil[$firstKey];
                  }
                }
              ?>
              
              <?php if(!$dataProfil): ?>
                <div class="alert alert-warning text-center">
                  <i class="fas fa-exclamation-triangle me-2"></i>Belum ada data profil. 
                  <a href="<?= base_url('profil_perusahaan/edit/1') ?>" class="alert-link"><strong>Klik di sini untuk membuat data pertama.</strong></a>
                </div>
              <?php else: ?>
                
                <!-- Logo & Nama Perusahaan (Center) -->
                <div class="text-center mb-4 pb-3 border-bottom">
                  <?php if(!empty($dataProfil['logo'])): ?>
                    <img src="<?= base_url('uploads/profil/' . esc($dataProfil['logo'])) ?>" class="img-thumbnail mb-3" style="max-height:150px; max-width: 200px;" alt="Logo">
                  <?php else: ?>
                    <div class="bg-light rounded-circle p-4 mb-3 d-inline-block" style="width: 150px; height: 150px;">
                      <i class="fas fa-building fa-4x text-muted"></i>
                    </div>
                  <?php endif; ?>
                  <h4 class="mb-1 fw-bold"><?= esc($dataProfil['nama_perusahaan'] ?? '-') ?></h4>
                  <small class="text-muted">Profil Resmi Perusahaan</small>
                </div>

                <!-- Detail Data (2 Kolom) -->
                <div class="row">
                  <div class="col-md-6">
                    <table class="table table-borderless mb-0">
                      <tr>
                        <th width="120" class="text-muted small text-uppercase">Deskripsi</th>
                        <td><?= nl2br(esc((string)($dataProfil['deskripsi'] ?? '-'))) ?></td>
                      </tr>
                      <tr>
                        <th class="text-muted small text-uppercase">Visi</th>
                        <td><?= nl2br(esc((string)($dataProfil['visi'] ?? '-'))) ?></td>
                      </tr>
                    </table>
                  </div>
                  <div class="col-md-6">
                    <table class="table table-borderless mb-0">
                      <tr>
                        <th width="120" class="text-muted small text-uppercase">Misi</th>
                        <td><?= nl2br(esc((string)($dataProfil['misi'] ?? '-'))) ?></td>
                      </tr>
                      <tr>
                        <th class="text-muted small text-uppercase">Alamat</th>
                        <td><?= nl2br(esc((string)($dataProfil['alamat'] ?? '-'))) ?></td>
                      </tr>
                      <tr>
                        <th class="text-muted small text-uppercase">Telepon</th>
                        <td>
                          <?php 
                            $telepon = (string)($dataProfil['telepon'] ?? '');
                            $teleponClean = preg_replace('/[^0-9]/', '', $telepon);
                          ?>
                          <a href="https://wa.me/<?= $teleponClean ?: '628817471093' ?>" target="_blank" rel="noopener" class="text-success text-decoration-none">
                            <i class="fab fa-whatsapp me-1"></i><?= esc($telepon ?: '-') ?>
                          </a>
                        </td>
                      </tr>
                      <tr>
                        <th class="text-muted small text-uppercase">Email</th>
                        <td>
                          <?php $email = (string)($dataProfil['email'] ?? ''); ?>
                          <a href="mailto:<?= esc($email) ?>" class="text-primary text-decoration-none">
                            <i class="fas fa-envelope me-1"></i><?= esc($email ?: '-') ?>
                          </a>
                        </td>
                      </tr>
                    </table>
                  </div>
                </div>

              <?php endif; ?>
            </div>
            

        </div>
      </div>

    </div>
  </section>
  <!-- /.content -->

</div>
<!-- /.content-wrapper -->

<?= $this->include('layouts/footer') ?>