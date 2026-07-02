  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>&copy; <?= date('Y') ?> <?= esc($profil['nama_perusahaan'] ?? 'Hidayah Aulya Kost') ?>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0.0
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>

<script>
  $(document).ready(function() {
    // Aktifkan menu sesuai URL
    var current_url = window.location.pathname;
    $('a.nav-link[href="' + current_url + '"]').addClass('active');
    $('a.nav-link[href="' + current_url + '"]').closest('.nav-item').addClass('active');
    
    // Auto close flash message
    setTimeout(function() {
      $('.alert').fadeOut('slow');
    }, 5000);
  });
</script>
</body>
</html>