<?= $this->extend('plus/layout') ?>
<?= $this->section('content') ?>
<h1>Profil <?= esc($site_name) ?></h1>
<p class="plus-lead"><?= esc($site_description) ?></p>

<section class="plus-card plus-wide plus-chair">
  <h2>Sambutan Ketua Yayasan</h2>
  <?php if (trim($yayasan['chair_photo']) !== ''): $photo = preg_match('#^https?://#', $yayasan['chair_photo']) ? $yayasan['chair_photo'] : base_url(ltrim($yayasan['chair_photo'], '/')); ?>
    <img class="plus-chair-photo" src="<?= esc($photo) ?>" alt="Ketua Yayasan">
  <?php endif; ?>
  <?php if (trim($yayasan['chair_name']) !== ''): ?>
    <p><strong><?= esc($yayasan['chair_name']) ?></strong> — Ketua Yayasan</p>
  <?php else: ?>
    <p class="plus-note">Nama Ketua Yayasan belum diisi admin.</p>
  <?php endif; ?>
  <?php if (trim($yayasan['chair_greeting']) !== ''): ?>
    <div><?= nl2br(esc($yayasan['chair_greeting'])) ?></div>
  <?php else: ?>
    <p class="plus-note">Sambutan Ketua Yayasan belum diisi admin.</p>
  <?php endif; ?>
</section>

<?php if (trim($yayasan['history']) !== ''): ?>
<section class="plus-card plus-wide"><h2>Sejarah Yayasan</h2><div><?= nl2br(esc($yayasan['history'])) ?></div></section>
<?php endif; ?>

<?php if (trim($yayasan['visi']) !== '' || trim($yayasan['misi']) !== ''): ?>
<section class="plus-card plus-wide">
  <?php if (trim($yayasan['visi']) !== ''): ?><h2>Visi Yayasan</h2><div><?= nl2br(esc($yayasan['visi'])) ?></div><?php endif; ?>
  <?php if (trim($yayasan['misi']) !== ''): ?><h2>Misi Yayasan</h2><div><?= nl2br(esc($yayasan['misi'])) ?></div><?php endif; ?>
</section>
<?php endif; ?>

<?php if (trim($yayasan['structure']) !== ''): ?>
<section class="plus-card plus-wide"><h2>Struktur / Pengurus Yayasan</h2><div><?= nl2br(esc($yayasan['structure'])) ?></div></section>
<?php endif; ?>

<h2>Tiga Jenjang Pendidikan</h2>
<?= plus_unit_cards() ?>
<?= $this->endSection() ?>
