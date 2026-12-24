<?= $this->extend('plus/layout') ?>
<?= $this->section('content') ?>
<h1>PPDB / SPMB <?= esc($site_name) ?></h1>
<p class="plus-lead">Penerimaan peserta didik baru untuk tiga jenjang. Pilih jenjang tujuan, baca infonya, lalu daftar lewat tautan atau WhatsApp panitia jenjang tersebut.</p>

<div class="plus-unit-cards">
<?php foreach ($units as $slug => $u): ?>
  <article class="plus-unit-card plus-ppdb-card">
    <?= plus_jenjang_badge($slug) ?>
    <strong><?= esc($u['name']) ?></strong>
    <span><?= esc($u['desc']) ?></span>
    <?php if (trim($u['ppdb_info']) !== ''): ?><span><?= nl2br(esc($u['ppdb_info'])) ?></span>
    <?php else: ?><span class="plus-note">Info jadwal dan syarat PPDB jenjang ini belum diisi admin; hubungi madrasah untuk keterangan.</span><?php endif; ?>
    <span class="plus-ppdb-actions">
      <a class="plus-btn" href="<?= base_url($slug . '/ppdb') ?>">PPDB <?= esc($u['label']) ?></a>
      <?php if (trim($u['ppdb_url']) !== ''): ?>
        <a class="plus-btn plus-btn-gold" href="<?= esc($u['ppdb_url']) ?>" target="_blank" rel="noopener">Daftar <?= esc($u['label']) ?></a>
      <?php endif; ?>
      <?php if (trim($u['ppdb_wa']) !== ''): ?>
        <a class="plus-btn" href="<?= esc(\App\Libraries\Plus::waLink($u['ppdb_wa'], 'Assalamualaikum, saya ingin bertanya tentang PPDB ' . $u['name'] . '.')) ?>" target="_blank" rel="noopener">WhatsApp Panitia</a>
      <?php endif; ?>
    </span>
  </article>
<?php endforeach; ?>
</div>
<p class="plus-note">Belum yakin jenjangnya? Hubungi kami di <?= esc($contact_phone) ?> atau <?= esc($contact_email) ?>.</p>
<?= $this->endSection() ?>
