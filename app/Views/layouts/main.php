<?= $this->include('layout/header') ?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid"><div class="row mb-2"><div class="col-sm-6"><h1><?= esc($title ?? 'Dashboard') ?></h1></div></div></div>
  </section>
  <section class="content">
    <div class="container-fluid">
      <?php if(session()->getFlashdata('success')): ?><div class="alert alert-success"><?= session()->getFlashdata('success') ?></div><?php endif; ?>
      <?= $this->renderSection('content') ?>
    </div>
  </section>
</div>
<?= $this->include('layout/footer') ?>