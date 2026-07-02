<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= esc($profil['deskripsi'] ?? 'Kost putri eksklusif di Dramaga') ?>">
  <title><?= esc($profil['nama_perusahaan'] ?? 'Hidayah Aulya Kost') ?> - Exclusive Women's Dormitory</title>
  
  <!-- Google Fonts Premium -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Custom CSS -->
  <style>
    :root {
      --primary: #6B4C9A; --primary-dark: #4A3366; --accent: #D4AF37;
      --accent-hover: #B8962E; --light: #F8F5FA; --dark: #1A1A2E;
      --text: #333344; --text-light: #666677;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body { font-family: 'Poppins', sans-serif; color: var(--text); background: #fff; line-height: 1.6; }
    h1,h2,h3,h4,h5,h6 { font-family: 'Playfair Display', serif; font-weight: 600; color: var(--dark); }
    section { padding: 100px 0; }
    
    /* Navbar */
    .navbar { padding: 15px 0; transition: all 0.4s ease; background: transparent; }
    .navbar.scrolled { background: rgba(26,26,46,0.95) !important; padding: 10px 0; box-shadow: 0 5px 30px rgba(0,0,0,0.15); }
    .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: #fff !important; }
    .navbar-brand span { color: var(--accent); }
    .navbar-nav .nav-link { color: rgba(255,255,255,0.9) !important; font-weight: 400; margin: 0 8px; position: relative; transition: color 0.3s; }
    .navbar-nav .nav-link::after { content: ''; position: absolute; bottom: -5px; left: 50%; width: 0; height: 2px; background: var(--accent); transition: all 0.3s; transform: translateX(-50%); }
    .navbar-nav .nav-link:hover::after { width: 70%; }
    .navbar-nav .nav-link:hover { color: var(--accent) !important; }
    .btn-admin { background: var(--accent); color: var(--dark) !important; font-weight: 500; border-radius: 30px; padding: 8px 25px; transition: all 0.3s; }
    .btn-admin:hover { background: var(--accent-hover); transform: translateY(-2px); box-shadow: 0 5px 20px rgba(212,175,55,0.4); }
    
    /* Hero */
    .hero { 
      background: linear-gradient(135deg, rgba(26,26,46,0.85), rgba(107,76,154,0.75)), 
                  url('<?= !empty($galeri[0]["gambar"]) ? base_url("uploads/galeri/".$galeri[0]["gambar"]) : (!empty($profil["logo"]) ? base_url("uploads/profil/".$profil["logo"]) : "https://via.placeholder.com/1920x1080?text=" . urlencode($profil["nama_perusahaan"] ?? "Kost")) ?>') 
                  center/cover no-repeat; 
      height: 100vh; min-height: 700px; display: flex; align-items: center; justify-content: center; text-align: center; position: relative; overflow: hidden; 
    }
    .hero::before { content: ''; position: absolute; top:0;left:0;right:0;bottom:0; background: radial-gradient(ellipse at bottom, rgba(212,175,55,0.1) 0%, transparent 70%); pointer-events: none; }
    .hero-content { position: relative; z-index: 2; animation: fadeInUp 1s ease; }
    .hero-badge { display: inline-block; background: rgba(212,175,55,0.2); color: var(--accent); padding: 8px 25px; border-radius: 30px; font-size: 0.85rem; font-weight: 500; letter-spacing: 1px; margin-bottom: 25px; border: 1px solid var(--accent); }
    .hero h1 { font-size: 3.5rem; color: #fff; margin-bottom: 20px; line-height: 1.2; }
    .hero h1 span { color: var(--accent); }
    .hero p { font-size: 1.25rem; color: rgba(255,255,255,0.9); margin-bottom: 35px; max-width: 600px; margin-left: auto; margin-right: auto; }
    .hero-btns .btn { padding: 14px 35px; font-weight: 500; border-radius: 30px; margin: 5px; transition: all 0.3s; }
    .btn-primary-custom { background: var(--accent); color: var(--dark); border: none; }
    .btn-primary-custom:hover { background: var(--accent-hover); transform: translateY(-3px); box-shadow: 0 10px 30px rgba(212,175,55,0.4); }
    .btn-outline-custom { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,0.6); }
    .btn-outline-custom:hover { background: #fff; color: var(--primary); border-color: #fff; transform: translateY(-3px); }
    
    /* Section Title */
    .section-title { text-align: center; margin-bottom: 60px; position: relative; }
    .section-title h2 { font-size: 2.5rem; margin-bottom: 15px; position: relative; display: inline-block; }
    .section-title h2::after { content: ''; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 70px; height: 3px; background: linear-gradient(90deg, var(--primary), var(--accent)); border-radius: 2px; }
    .section-title p { color: var(--text-light); font-size: 1.1rem; margin-top: 25px; max-width: 500px; margin-left: auto; margin-right: auto; }
    
    /* About */
    #about { background: var(--light); }
    .about-image { position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.15); }
    .about-image img { transition: transform 0.5s; width: 100%; }
    .about-image:hover img { transform: scale(1.05); }
    .about-image::before { content: ''; position: absolute; top:20px;left:20px;right:-20px;bottom:-20px; border: 3px solid var(--accent); border-radius: 20px; z-index: -1; opacity: 0.3; }
    .about-content h4 { font-size: 1.8rem; margin-bottom: 20px; color: var(--primary-dark); }
    .about-content p { color: var(--text-light); margin-bottom: 25px; font-size: 1.05rem; }
    .vision-mission { background: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); margin-top: 20px; }
    .vision-mission h6 { color: var(--primary); font-size: 1.1rem; margin-bottom: 12px; display: flex; align-items: center; }
    .vision-mission h6 i { color: var(--accent); margin-right: 10px; font-size: 1.2rem; }
    .vision-mission ul { list-style: none; padding-left: 0; }
    .vision-mission li { padding: 5px 0; color: var(--text-light); position: relative; padding-left: 22px; }
    .vision-mission li::before { content: '✦'; position: absolute; left: 0; color: var(--accent); font-size: 0.9rem; }
    
    /* Rooms */
    .room-card { background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.12); transition: all 0.4s ease; height: 100%; position: relative; }
    .room-card:hover { transform: translateY(-10px); box-shadow: 0 25px 60px rgba(0,0,0,0.2); }
    .room-card .card-header { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #fff; padding: 12px; font-size: 0.85rem; font-weight: 500; letter-spacing: 1px; text-transform: uppercase; }
    .room-card .card-header.best { background: linear-gradient(135deg, #27ae60, #219653); }
    .room-card .card-header.recommended { background: linear-gradient(135deg, var(--accent), var(--accent-hover)); color: var(--dark); }
    .room-card .card-img-top { height: 220px; object-fit: cover; transition: transform 0.5s; }
    .room-card:hover .card-img-top { transform: scale(1.08); }
    .room-card .card-body { padding: 30px; }
    .room-card .card-title { font-size: 1.5rem; color: var(--primary-dark); margin-bottom: 10px; }
    .room-card .price { font-size: 2rem; font-weight: 700; color: var(--accent); margin: 15px 0; font-family: 'Playfair Display', serif; }
    .room-card .price span { font-size: 1rem; color: var(--text-light); font-weight: 400; font-family: 'Poppins', sans-serif; }
    .room-card .promo-badge { background: linear-gradient(135deg, var(--accent), var(--accent-hover)); color: var(--dark); padding: 8px 15px; border-radius: 8px; font-size: 0.85rem; font-weight: 500; display: inline-flex; align-items: center; margin-bottom: 20px; }
    .room-card .promo-badge i { margin-right: 8px; }
    .room-card h6 { color: var(--primary); font-size: 1rem; margin: 20px 0 12px; display: flex; align-items: center; }
    .room-card h6 i { margin-right: 10px; color: var(--accent); }
    .room-card ul { list-style: none; padding: 0; margin: 0 0 25px; }
    .room-card ul li { padding: 6px 0; color: var(--text-light); font-size: 0.95rem; display: flex; align-items: center; }
    .room-card ul li i { color: #27ae60; margin-right: 12px; font-size: 0.9rem; }
    .room-card .btn-book { background: var(--primary); color: #fff; border: none; padding: 12px 25px; border-radius: 30px; font-weight: 500; width: 100%; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
    .room-card .btn-book:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 10px 25px rgba(107,76,154,0.4); }
    .room-card .btn-book i { margin-right: 8px; }
    
    /* Info Banner */
    .info-banner { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: 20px; padding: 40px; text-align: center; color: #fff; margin-top: 50px; }
    .info-banner h4 { color: #fff; margin-bottom: 25px; font-size: 1.8rem; }
    .info-banner .info-item { padding: 20px; }
    .info-banner i { font-size: 2.5rem; color: var(--accent); margin-bottom: 15px; }
    .info-banner h6 { color: #fff; font-size: 1.1rem; margin-bottom: 8px; }
    .info-banner p { color: rgba(255,255,255,0.85); font-size: 0.95rem; margin: 0; }
    
    /* Gallery */
    #galeri { background: var(--light); }
    .gallery-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
    .gallery-item { position: relative; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); cursor: pointer; aspect-ratio: 4/3; }
    .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
    .gallery-item:hover img { transform: scale(1.1); }
    .gallery-item::before { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(26,26,46,0.8), transparent); opacity: 0; transition: opacity 0.3s; }
    .gallery-item:hover::before { opacity: 1; }
    .gallery-item .caption { position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; color: #fff; transform: translateY(20px); opacity: 0; transition: all 0.3s; }
    .gallery-item:hover .caption { transform: translateY(0); opacity: 1; }
    .gallery-item .caption h6 { color: #fff; font-size: 1.1rem; margin-bottom: 5px; }
    
    /* Contact */
    .contact-wrapper { display: grid; grid-template-columns: 1fr 1.3fr; gap: 40px; align-items: start; }
    .contact-info { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: 25px; padding: 40px; color: #fff; position: sticky; top: 100px; }
    .contact-info h5 { color: #fff; font-size: 1.5rem; margin-bottom: 30px; display: flex; align-items: center; }
    .contact-info h5 i { color: var(--accent); margin-right: 12px; font-size: 1.4rem; }
    .contact-item { display: flex; margin-bottom: 25px; align-items: flex-start; }
    .contact-item i { color: var(--accent); font-size: 1.3rem; margin-right: 15px; margin-top: 3px; min-width: 24px; }
    .contact-item strong { display: block; margin-bottom: 3px; font-weight: 500; }
    .contact-item p { color: rgba(255,255,255,0.85); margin: 0; font-size: 0.95rem; }
    .btn-whatsapp { background: #25D366; color: #fff; border: none; padding: 15px 30px; border-radius: 30px; font-weight: 600; font-size: 1.05rem; width: 100%; display: flex; align-items: center; justify-content: center; transition: all 0.3s; margin-top: 10px; }
    .btn-whatsapp:hover { background: #128C7E; transform: translateY(-3px); box-shadow: 0 15px 35px rgba(37,211,102,0.4); }
    .btn-whatsapp i { margin-right: 12px; font-size: 1.3rem; }
    .contact-info .response-time { text-align: center; margin-top: 25px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.2); font-size: 0.9rem; color: rgba(255,255,255,0.8); }
    .contact-form { background: #fff; border-radius: 25px; padding: 40px; box-shadow: 0 20px 50px rgba(0,0,0,0.12); }
    .contact-form h5 { color: var(--primary-dark); font-size: 1.5rem; margin-bottom: 25px; display: flex; align-items: center; }
    .contact-form h5 i { color: var(--accent); margin-right: 12px; }
    .form-control { border: 2px solid #e0e0e0; border-radius: 12px; padding: 14px 20px; font-size: 1rem; transition: all 0.3s; background: var(--light); }
    .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(107,76,154,0.15); background: #fff; }
    .form-label { font-weight: 500; color: var(--dark); margin-bottom: 8px; }
    .btn-submit { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #fff; border: none; padding: 15px 40px; border-radius: 30px; font-weight: 600; font-size: 1.05rem; width: 100%; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
    .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(107,76,154,0.4); }
    .btn-submit i { margin-right: 10px; }
    
    /* Footer */
    footer { background: var(--dark); color: rgba(255,255,255,0.85); padding: 50px 0 30px; text-align: center; }
    footer .brand { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; color: #fff; margin-bottom: 15px; display: block; }
    footer .brand span { color: var(--accent); }
    footer p { margin: 0; font-size: 0.95rem; }
    footer small { display: block; margin-top: 10px; color: rgba(255,255,255,0.6); font-size: 0.9rem; }
    .footer-divider { width: 60px; height: 3px; background: linear-gradient(90deg, var(--primary), var(--accent)); margin: 20px auto; border-radius: 2px; }
    
    /* Animations */
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
    .animate-on-scroll { opacity: 0; transform: translateY(30px); transition: all 0.6s ease; }
    .animate-on-scroll.animated { opacity: 1; transform: translateY(0); }
    
    /* Responsive */
    @media (max-width: 991px) { .hero h1 { font-size: 2.8rem; } .contact-wrapper { grid-template-columns: 1fr; } .contact-info { position: static; } section { padding: 70px 0; } }
    @media (max-width: 768px) { .hero h1 { font-size: 2.3rem; } .hero p { font-size: 1.1rem; } .section-title h2 { font-size: 2rem; } .room-card .price { font-size: 1.7rem; } }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#"><?= esc($profil['nama_perusahaan'] ?? 'Hidayah Aulya Kost') ?></a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav align-items-center">
          <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#kamar">Kamar</a></li>
          <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
          <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="hero" id="home">
    <div class="container hero-content">
      <span class="hero-badge">✦ Special Boarding House for Women ✦</span>
      <h1>Kost Elegan & Nyaman<br><span>di Jantung Dramaga</span></h1>
      <p><?= esc($profil['deskripsi'] ?? 'Fasilitas premium, keamanan 24 jam, dan lokasi strategis 200m dari pintu masuk IPB.') ?></p>
      <div class="hero-btns">
        <a href="#kamar" class="btn btn-primary-custom"><i class="fas fa-bed me-2"></i>Lihat Kamar</a>
        <a href="#kontak" class="btn btn-outline-custom"><i class="fas fa-comment me-2"></i>Konsultasi Gratis</a>
      </div>
    </div>
  </section>

  <!-- ABOUT SECTION -->
  <section id="about">
    <div class="container">
      <div class="section-title">
        <h2>Tentang Kami</h2>
        <p>Kenyamanan dan keamanan adalah prioritas utama kami</p>
      </div>
      
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <div class="about-image">
            <?php 
              // ✅ LOGIKA GAMBAR ABOUT: PRIORITAS uploads/profil/ (Logo Perusahaan)
              $aboutImageUrl = '';
              
              // 1. PRIORITAS UTAMA: Logo dari profil (folder: uploads/profil/)
              if (!empty($profil['logo'])) {
                  if (file_exists('uploads/profil/' . $profil['logo'])) {
                      $aboutImageUrl = base_url('uploads/profil/' . $profil['logo']);
                  }
              }
              
              // 2. Fallback: Gambar dari galeri pertama (folder: uploads/galeri/)
              if (empty($aboutImageUrl) && !empty($galeri) && !empty($galeri[0]['gambar'])) {
                  if (file_exists('uploads/galeri/' . $galeri[0]['gambar'])) {
                      $aboutImageUrl = base_url('uploads/galeri/' . $galeri[0]['gambar']);
                  }
              }
              
              // 3. Fallback Terakhir: Placeholder
              if (empty($aboutImageUrl)) {
                  $aboutImageUrl = 'https://via.placeholder.com/600x450?text=' . urlencode($profil['nama_perusahaan'] ?? 'Kost');
              }
            ?>
            <img src="<?= $aboutImageUrl ?>" 
                 class="img-fluid" alt="Interior Kost"
                 loading="lazy"
                 onerror="this.src='https://via.placeholder.com/600x450?text=Interior+Kost'">
          </div>
        </div>
        <div class="col-lg-6">
          <div class="about-content">
            <h4><?= esc($profil['nama_perusahaan'] ?? 'Hidayah Aulya Kost') ?></h4>
            <p class="text-muted"><?= esc($profil['deskripsi'] ?? 'Kami menghadirkan konsep kost modern yang mengutamakan kenyamanan, privasi, dan keamanan.') ?></p>
            
            <div class="vision-mission">
              <h6><i class="fas fa-bullseye"></i>Visi Kami</h6>
              <p class="mb-3 small text-muted"><?= esc($profil['visi'] ?? 'Menjadi referensi kost putri terbaik di Dramaga.') ?></p>
              
              <h6 class="mt-4"><i class="fas fa-list-check"></i>Komitmen Kami</h6>
              <ul class="mb-0">
                <?php if(!empty($profil['misi'])): 
                  $misi = explode('.', $profil['misi']);
                  foreach(array_filter($misi) as $m): if(strlen(trim($m))>5): ?>
                    <li><?= esc(trim($m)) ?></li>
                <?php endif; endforeach; else: ?>
                  <li>Fasilitas premium dengan perawatan rutin</li>
                  <li>Keamanan 24 jam dengan sistem akses terbatas</li>
                  <li>Lingkungan bersih, tenang, dan kondusif</li>
                <?php endif; ?>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- KAMAR SECTION (DYNAMIC) -->
  <section id="kamar">
    <div class="container">
      <div class="section-title">
        <h2>Pilihan Kamar</h2>
        <p>Dirancang dengan perhatian terhadap setiap detail untuk kenyamanan maksimal</p>
      </div>
      
      <div class="row g-4">
        <?php if(!empty($layanan)): ?>
          <?php foreach($layanan as $kamar): ?>
          <div class="col-lg-4 col-md-6">
            <div class="room-card">
              <?php 
                $badgeClass = ''; $badgeText = '';
                $nama = strtolower($kamar['nama_layanan'] ?? '');
                if(strpos($nama, 'suite') !== false) {
                  $badgeClass = ''; $badgeText = '<i class="fas fa-clock me-1"></i>Short Stay';
                } elseif(strpos($nama, 'superior') !== false) {
                  $badgeClass = 'best'; $badgeText = '<i class="fas fa-star me-1"></i>Best Value';
                } else {
                  $badgeClass = 'recommended'; $badgeText = '<i class="fas fa-crown me-1"></i>Most Popular';
                }
              ?>
              <div class="card-header <?= $badgeClass ?>"><?= $badgeText ?></div>
              
              <!-- ✅ GAMBAR KAMAR: Path ke uploads/layanan/ -->
              <?php 
                $kamarImageUrl = '';
                if (!empty($kamar['gambar'])) {
                    if (file_exists('uploads/layanan/' . $kamar['gambar'])) {
                        $kamarImageUrl = base_url('uploads/layanan/' . $kamar['gambar']);
                    } else {
                        $kamarImageUrl = 'https://via.placeholder.com/400x250?text=File+Hilang';
                    }
                } else {
                    $kamarImageUrl = 'https://via.placeholder.com/400x250?text=' . urlencode($kamar['nama_layanan'] ?? 'Kamar');
                }
              ?>
              <img src="<?= $kamarImageUrl ?>" 
                   class="card-img-top" 
                   alt="<?= esc($kamar['nama_layanan']) ?>"
                   loading="lazy"
                   onerror="this.src='https://via.placeholder.com/400x250?text=Error+Gambar'">
              
              <div class="card-body">
                <h5 class="card-title"><?= esc($kamar['nama_layanan']) ?></h5>
                
                <!-- Harga & Tipe -->
                <div class="price">
                  Rp <?= number_format($kamar['harga'] ?? 0, 0, ',', '.') ?>
                  <span>/<?= esc($kamar['tipe'] ?? 'bulan') ?></span>
                </div>
                
                <?php if(stripos($kamar['deskripsi'] ?? '', 'gratis') !== false): ?>
                <div class="promo-badge"><i class="fas fa-gift"></i>Promo Spesial</div>
                <?php endif; ?>
                
                <h6><i class="fas fa-home"></i>Fasilitas</h6>
                <ul>
                  <?php 
                    $deskripsi = $kamar['deskripsi'] ?? '';
                    $fasilitas = explode('.', str_replace(',', '.', $deskripsi));
                    foreach(array_filter($fasilitas) as $f): 
                      $f = trim($f);
                      if(strlen($f) > 3): 
                  ?>
                  <li><i class="fas fa-check-circle"></i><?= esc($f) ?></li>
                  <?php endif; endforeach; ?>
                </ul>
                
                <!-- ✅ Tombol Booking - WhatsApp API -->
                <a href="https://api.whatsapp.com/send/?phone=<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', ($profil['telepon'] ?? '') ?: '628817471093')) ?>&text=<?= urlencode('Halo Admin, saya tertarik dengan kamar ' . ($kamar['nama_layanan'] ?? '')) ?>&type=phone_number&app_absent=0" 
                   class="btn btn-book" target="_blank" rel="noopener">
                   <i class="fab fa-whatsapp"></i>Booking Sekarang
                </a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="col-12 text-center"><p class="text-muted">Belum ada data kamar yang tersedia.</p></div>
        <?php endif; ?>
      </div>
      
      <!-- Info Banner -->
      <div class="info-banner animate-on-scroll">
        <h4><i class="fas fa-info-circle me-2"></i>Kenapa Memilih Kami?</h4>
        <div class="row g-3">
          <div class="col-md-4 info-item">
            <i class="fas fa-shield-alt"></i><h6>Khusus Putri</h6>
            <p>Lingkungan aman dengan akses terbatas dan pengawasan 24 jam</p>
          </div>
          <div class="col-md-4 info-item">
            <i class="fas fa-map-marker-alt"></i><h6>Lokasi Premium</h6>
            <p><?= esc($profil['alamat'] ?? '200m dari pintu masuk IPB, dekat kampus & pusat aktivitas') ?></p>
          </div>
          <div class="col-md-4 info-item">
            <i class="fas fa-gem"></i><h6>Nilai Terbaik</h6>
            <p>Fasilitas lengkap dengan harga kompetitif & promo menarik</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- GALLERY SECTION (DYNAMIC) -->
  <section id="galeri">
    <div class="container">
      <div class="section-title">
        <h2>Galeri</h2>
        <p>Lihat langsung keindahan dan kenyamanan fasilitas kami</p>
      </div>
      
      <div class="gallery-grid">
        <?php if(!empty($galeri)): ?>
          <?php foreach($galeri as $foto): ?>
          <div class="gallery-item">
            <?php 
              // ✅ GAMBAR GALERI: Path ke uploads/galeri/
              $galleryImageUrl = '';
              if (!empty($foto['gambar'])) {
                  if (file_exists('uploads/galeri/' . $foto['gambar'])) {
                      $galleryImageUrl = base_url('uploads/galeri/' . $foto['gambar']);
                  } else {
                      $galleryImageUrl = 'https://via.placeholder.com/400x300?text=File+Hilang';
                  }
              } else {
                  $galleryImageUrl = 'https://via.placeholder.com/400x300?text=' . urlencode($foto['judul'] ?? 'Galeri');
              }
            ?>
            <img src="<?= $galleryImageUrl ?>" 
                 alt="<?= esc($foto['judul']) ?>"
                 loading="lazy"
                 onerror="this.src='https://via.placeholder.com/400x300?text=Error+Gambar'">
            <div class="caption">
              <h6><?= esc($foto['judul']) ?></h6>
              <small class="text-white-50"><?= esc($foto['deskripsi'] ?? '') ?></small>
            </div>
          </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="col-12 text-center"><p class="text-muted">Belum ada foto galeri yang tersedia.</p></div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- CONTACT SECTION (DYNAMIC) -->
  <section id="kontak">
    <div class="container">
      <div class="section-title">
        <h2>Hubungi Kami</h2>
        <p>Siap membantu pertanyaan dan kebutuhan hunian Anda</p>
      </div>
      
      <div class="contact-wrapper">
        <div class="contact-info">
          <h5><i class="fas fa-headset"></i>Informasi Kontak</h5>
          
          <div class="contact-item">
            <i class="fas fa-map-marker-alt"></i>
            <div>
              <strong>Alamat</strong>
<p>
    <?= nl2br(esc( (!empty($profil) && isset($profil['alamat'])) ? (string)$profil['alamat'] : 'Jl Perwira No.2, Babakan - Dramaga, Bogor' )) ?>
</p>
            </div>
          </div>
          
          <div class="contact-item">
            <i class="fas fa-phone-alt"></i>
            <div>
              <strong>Telepon / WhatsApp</strong>
              <p><?= esc($profil['telepon'] ?? '+62 881-7471-093') ?></p>
            </div>
          </div>
          
          <div class="contact-item">
            <i class="fas fa-envelope"></i>
            <div>
              <strong>Email</strong>
              <p><?= esc($profil['email'] ?? 'admmin@hidayahaulya.my.id') ?></p>
            </div>
          </div>
          
          <!-- ✅ Tombol WhatsApp Kontak - API -->
          <a href="https://api.whatsapp.com/send/?phone=<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', ($profil['telepon'] ?? '') ?: '628817471093')) ?>&text=<?= urlencode('Halo Admin ' . ($profil['nama_perusahaan'] ?? 'Hidayah Aulya Kost') . ', saya ingin bertanya tentang kamar.') ?>&type=phone_number&app_absent=0" 
             class="btn btn-whatsapp" target="_blank" rel="noopener">
            <i class="fab fa-whatsapp"></i>Chat WhatsApp Sekarang
          </a>
          
          <div class="response-time">
            <i class="fas fa-clock me-1"></i> Respon cepat: 08.00 - 20.00 WIB
          </div>
        </div>
        <div class="map-container mb-5">
    <!-- ✅ Google Maps Iframe - Responsive -->
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.6739254568997!2d106.72782487418525!3d-6.562779393430423!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c5b08b99e09b%3A0x5a373db1b72c079e!2sKos%20Hidayah%20Aulya!5e0!3m2!1sen!2sid!4v1780472713626!5m2!1sen!2sid"
        width="100%" 
        height="450" 
        style="border:0; border-radius: 24px;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade"
        title="Lokasi Hidayah Aulya Cafe and Mart">
    </iframe>
</div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <span class="brand"><?= esc($profil['nama_perusahaan'] ?? 'Hidayah Aulya Kost') ?></span>
      <div class="footer-divider"></div>
      <p>&copy; <?= date('Y') ?> <?= esc($profil['nama_perusahaan'] ?? 'Hidayah Aulya Kost') ?>. All Rights Reserved.</p>
      <small><?= esc($profil['alamat'] ?? 'Dramaga, Bogor') ?> • Special Boarding House for Women</small>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Navbar scroll effect
      window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) { navbar.classList.add('scrolled'); } 
        else { navbar.classList.remove('scrolled'); }
      });
      
      // Close mobile menu after click
      document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
        link.addEventListener('click', () => {
          const collapse = document.querySelector('.navbar-collapse');
          if (collapse.classList.contains('show')) { new bootstrap.Collapse(collapse).hide(); }
        });
      });
      
      // Scroll animation
      const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) { entry.target.classList.add('animated'); observer.unobserve(entry.target); }
        });
      }, observerOptions);
      document.querySelectorAll('.animate-on-scroll, .room-card, .gallery-item').forEach(el => {
        el.classList.add('animate-on-scroll'); observer.observe(el);
      });
    });
  </script>
</body>
</html>