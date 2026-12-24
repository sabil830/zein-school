<?= $this->extend('plus/layout') ?>
<?= $this->section('content') ?>
<?php $u = $unit; ?>
<p><?= plus_jenjang_badge($u['slug']) ?></p>
<h1><?= esc($u['name']) ?></h1>
<p class="plus-lead"><?= esc($u['desc']) ?></p>

<div class="plus-unit-cards">
<?php foreach ($units as $slug => $other): ?>
  <a class="plus-unit-card<?= $slug === $u['slug'] ? ' active' : '' ?>" href="<?= base_url('jenjang/' . $slug) ?>">
    <?= plus_jenjang_badge($slug) ?><strong><?= esc($other['name']) ?></strong>
  </a>
<?php endforeach; ?>
</div>

<?php $stats = array_filter([
    'Siswa' => $u['stats_siswa'], 'Guru & Tendik' => $u['stats_guru'],
    'Prestasi' => $u['stats_prestasi'], 'Alumni' => $u['stats_alumni'],
], static fn ($v) => trim((string) $v) !== ''); ?>
<?php if ($stats !== []): ?>
<div class="plus-cards">
  <?php foreach ($stats as $label => $value): ?>
  <div class="plus-info-card"><span class="plus-info-label"><?= esc($label) ?></span><strong><?= esc($value) ?></strong></div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<section class="plus-card plus-wide">
  <h2>Sambutan <?= esc($u['head_role']) ?></h2>
  <?php if (trim($u['head']) !== ''): ?>
    <p><strong><?= esc($u['head']) ?></strong> — <?= esc($u['head_role']) ?> <?= esc($u['name']) ?></p>
  <?php else: ?>
    <p class="plus-note">Nama <?= esc(strtolower($u['head_role'])) ?> belum diisi admin.</p>
  <?php endif; ?>
  <?php if (trim($u['greeting']) !== ''): ?><div><?= nl2br(esc($u['greeting'])) ?></div>
  <?php else: ?><p class="plus-note">Sambutan belum diisi admin.</p><?php endif; ?>
</section>

<?php if (trim($u['visi']) !== '' || trim($u['misi']) !== ''): ?>
<section class="plus-card plus-wide">
  <?php if (trim($u['visi']) !== ''): ?><h2>Visi</h2><div><?= nl2br(esc($u['visi'])) ?></div><?php endif; ?>
  <?php if (trim($u['misi']) !== ''): ?><h2>Misi</h2><div><?= nl2br(esc($u['misi'])) ?></div><?php endif; ?>
</section>
<?php endif; ?>

<?php if (trim($u['programs']) !== '' || $programs_list !== []): ?>
<section class="plus-card plus-wide">
  <h2>Program <?= esc($u['label']) ?></h2>
  <?php if (trim($u['programs']) !== ''): ?><div><?= nl2br(esc($u['programs'])) ?></div><?php endif; ?>
  <?php foreach ($programs_list as $prog): ?>
    <p><strong><?= esc($prog['title']) ?></strong><?php if (!empty($prog['description'])): ?> — <?= esc($prog['description']) ?><?php endif; ?></p>
  <?php endforeach; ?>
</section>
<?php endif; ?>

<?php if ($teachers !== []): ?>
<h2>Guru <?= esc($u['label']) ?></h2>
<div class="plus-cards">
  <?php foreach ($teachers as $teacher): ?>
  <div class="plus-info-card"><strong><?= esc($teacher['name']) ?></strong>
    <span><?= esc($teacher['role'] ?? '') ?></span><?= plus_jenjang_badge($teacher['jenjang'] ?? $u['slug']) ?></div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<h2>Berita <?= esc($u['label']) ?></h2>
<?php if ($news !== []): ?>
<div class="plus-news-list">
  <?php foreach ($news as $n): ?>
  <a class="plus-news-item" href="<?= base_url('news/' . esc($n['slug'])) ?>">
    <?= plus_jenjang_badge($n['jenjang'] ?? $u['slug']) ?>
    <strong><?= esc($n['title']) ?></strong>
    <span><?= esc(date('j M Y', strtotime($n['published_at'] ?? $n['created_at'] ?? 'now'))) ?></span>
  </a>
  <?php endforeach; ?>
</div>
<p><a href="<?= base_url('news?jenjang=' . $u['slug']) ?>">Semua berita <?= esc($u['label']) ?> →</a></p>
<?php else: ?><p class="plus-note">Belum ada berita jenjang ini.</p><?php endif; ?>

<?php if ($achievements !== []): ?>
<h2>Prestasi <?= esc($u['label']) ?></h2>
<div class="plus-cards">
  <?php foreach ($achievements as $a): ?>
  <div class="plus-info-card"><?= plus_jenjang_badge($a['jenjang'] ?? $u['slug']) ?>
    <strong><?= esc($a['achievement'] ?? '') ?></strong>
    <span><?= esc($a['student_name'] ?? '') ?><?= !empty($a['year']) ? ' · ' . esc($a['year']) : '' ?></span></div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($galleries !== []): ?>
<h2>Galeri <?= esc($u['label']) ?></h2>
<div class="plus-gallery">
  <?php foreach ($galleries as $g): $img = preg_match('#^https?://#', $g['image'] ?? '') ? $g['image'] : base_url(ltrim($g['image'] ?? '', '/')); ?>
  <figure><img src="<?= esc($img) ?>" alt="<?= esc($g['caption'] ?? '') ?>" loading="lazy">
    <figcaption><?= plus_jenjang_badge($g['jenjang'] ?? $u['slug']) ?> <?= esc($g['caption'] ?? '') ?></figcaption></figure>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<p><a class="plus-btn" href="<?= base_url('ppdb') ?>">PPDB <?= esc($u['label']) ?></a>
<a class="plus-btn plus-btn-gold" href="<?= base_url('ptsp') ?>">PTSP Online</a></p>
<?= $this->endSection() ?>
