<?= $this->include('layouts/header') ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  
  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1><?= esc($title ?? 'Dashboard') ?></h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
            <li class="breadcrumb-item active"><?= esc($title ?? 'Dashboard') ?></li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      
      <!-- Flash Messages -->
      <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <i class="icon fas fa-check"></i> <?= session()->getFlashdata('success') ?>
        </div>
      <?php endif; ?>
      <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <i class="icon fas fa-ban"></i> <?= session()->getFlashdata('error') ?>
        </div>
      <?php endif; ?>

      <!-- 📊 KONTEN DASHBOARD (Info Box / Card) -->
      <div class="row">
        
        <!-- Kartu 1: Jenis Kamar -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <!-- ✅ Ambil dari variabel $total_kamar -->
              <h3><?= esc($total_kamar ?? 0) ?></h3>
              <p>Jenis Kamar</p>
            </div>
            <div class="icon"><i class="fas fa-bed"></i></div>
            <a href="/layanan" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Kartu 2: User Admin -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <!-- ✅ Ambil dari variabel $total_user -->
              <h3><?= esc($total_user ?? 0) ?></h3>
              <p>User Admin</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="/user_admin" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Kartu 3: Pesan Baru -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <!-- ✅ Ambil dari variabel $total_pesan -->
              <h3><?= esc($total_pesan ?? 0) ?></h3>
              <p>Pesan Baru</p>
            </div>
            <div class="icon"><i class="fas fa-envelope-open-text"></i></div>
            <a href="/kontak_pesan" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Kartu 4: Foto Galeri -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <!-- ✅ Ambil dari variabel $total_galeri -->
              <h3><?= esc($total_galeri ?? 0) ?></h3>
              <p>Foto Galeri</p>
            </div>
            <div class="icon"><i class="fas fa-images"></i></div>
            <a href="/galeri" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

      </div>
      <!-- /.row -->

      <!-- Welcome Card -->
      <div class="card card-outline card-primary">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-home mr-2"></i> Selamat Datang di Dashboard
          </h3>
        </div>
        <div class="card-body">
          <p>Halo, <strong><?= esc(session()->get('nama_lengkap')) ?></strong>!</p>
          <p>Silakan gunakan menu di sidebar untuk mengelola aplikasi Kost Hidayah Aulya.</p>
          <ul>
            <li><strong>Profil Perusahaan</strong>: Ubah nama, alamat, dan deskripsi kost.</li>
            <li><strong>Data Kamar</strong>: Atur harga dan fasilitas kamar.</li>
            <li><strong>Galeri Foto</strong>: Upload foto fasilitas untuk tampilan website.</li>
            <li><strong>Pesan Masuk</strong>: Lihat pesan dari calon penghuni.</li>
          </ul>
        </div>
      </div>

    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?= $this->include('layouts/footer') ?>