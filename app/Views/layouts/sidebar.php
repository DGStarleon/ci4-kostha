<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="/dashboard" class="brand-link text-center">
    <span class="brand-text"><?= esc($profil['nama_perusahaan'] ?? 'Admin Panel') ?></span>
  </a>
  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="img-circle elevation-2" alt="User">
      </div>
      <div class="info">
        <a href="#" class="d-block"><?= esc(session()->get('nama_lengkap') ?? 'Admin') ?></a>
        <small class="text-muted"><?= esc(session()->get('role') ?? 'Administrator') ?></small>
      </div>
    </div>
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item"><a href="/dashboard" class="nav-link <?= (strpos(uri_string(),'dashboard')!==false)?'active':'' ?>"><i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p></a></li>
        <li class="nav-item"><a href="/profil_perusahaan" class="nav-link <?= (strpos(uri_string(),'profil_perusahaan')!==false)?'active':'' ?>"><i class="nav-icon fas fa-building"></i><p>Profil Perusahaan</p></a></li>
        <li class="nav-item"><a href="/layanan" class="nav-link <?= (strpos(uri_string(),'layanan')!==false)?'active':'' ?>"><i class="nav-icon fas fa-bed"></i><p>Data Kamar</p></a></li>
        <li class="nav-item"><a href="/galeri" class="nav-link <?= (strpos(uri_string(),'galeri')!==false)?'active':'' ?>"><i class="nav-icon fas fa-images"></i><p>Galeri Foto</p></a></li>
        <li class="nav-item"><a href="/kontak_pesan" class="nav-link <?= (strpos(uri_string(),'kontak_pesan')!==false)?'active':'' ?>"><i class="nav-icon fas fa-envelope"></i><p>Pesan Kontak</p></a></li>
        <li class="nav-item"><a href="/user_admin" class="nav-link <?= (strpos(uri_string(),'user_admin')!==false)?'active':'' ?>"><i class="nav-icon fas fa-users-cog"></i><p>User Admin</p></a></li>
        <li class="nav-header mt-3">AKUN</li>
        <li class="nav-item"><a href="/logout" class="nav-link text-danger"><i class="nav-icon fas fa-sign-out-alt"></i><p>Logout</p></a></li>
      </ul>
    </nav>
  </div>
</aside>