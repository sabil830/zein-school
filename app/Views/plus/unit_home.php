<?= $this->extend('plus/unit_layout') ?>
<?= $this->section('content') ?>
<?php $u = $unit; ?>
<section class="plus-unit-hero">
<?= plus_jenjang_badge($u['slug']) ?>
<h1><?= esc($u['name']) ?></h1>
<p><?= esc($u['desc']) ?></p>
<p class="plus-unit-hero-actions">
<a class="plus-btn plus-btn-gold" href="<?= base_url($u['slug'] . '/ppdb') ?>">PPDB <?= esc($u['label']) ?></a>
<a class="plus-btn" href="<?= base_url('ptsp?jenjang=' . $u['slug']) ?>">PTSP <?= esc($u['label']) ?></a>
<a class="plus-btn" href="<?= base_url($u['slug'] . '/profil') ?>">Profil <?= esc($u['label']) ?></a>
</p></section>

<?php $stats = array_filter([
    'Siswa' => $u['stats_siswa'], 'Guru & Tendik' => $u['stats_guru'],
    'Prestasi' => $u['stats_prestasi'], 'Alumni' => $u['stats_alumni'],
], static fn ($v) => trim((string) $v) !== '' && trim((string) $v) !== '0'); ?>
<?php if ($stats !== []): ?>
<div class="plus-cards plus-unit-statgrid">
<?php foreach ($stats as $label => $value): ?>
<div class="plus-info-card"><span class="plus-info-label"><?= esc($label) ?></span><strong><?= esc($value) ?></strong></div>
<?php endforeach; ?></div>
<?php endif; ?>

<?php if (trim($u['head']) !== '' || trim($u['greeting']) !== ''): ?>
<section class="plus-card plus-wide plus-unit-greeting">
<h2>Sambutan <?= esc($u['head_role']) ?></h2>
<?php if (trim($u['head']) !== ''): ?><p><strong><?= esc($u['head']) ?></strong> — <?= esc($u['head_role']) ?> <?= esc($u['name']) ?></p><?php endif; ?>
<?php if (trim($u['greeting']) !== ''): ?><div><?= nl2br(esc($u['greeting'])) ?></div><?php endif; ?>
</section>
<?php endif; ?>

<?php if (trim($u['visi']) !== '' || trim($u['misi']) !== '' || trim($u['programs']) !== '' || $programs_list !== []): ?>
<section class="plus-card plus-wide">
<?php if (trim($u['visi']) !== ''): ?><h2>Visi <?= esc($u['label']) ?></h2><div><?= nl2br(esc($u['visi'])) ?></div><?php endif; ?>
<?php if (trim($u['misi']) !== ''): ?><h2>Misi <?= esc($u['label']) ?></h2><div><?= nl2br(esc($u['misi'])) ?></div><?php endif; ?>
<?php if (trim($u['programs']) !== '' || $programs_list !== []): ?>
<h2>Program <?= esc($u['label']) ?></h2>
<?php if (trim($u['programs']) !== ''): ?><div><?= nl2br(esc($u['programs'])) ?></div><?php endif; ?>
<?php foreach ($programs_list as $prog): ?><p><strong><?= esc($prog['title']) ?></strong><?php if (!empty($prog['description'])): ?> — <?= esc($prog['description']) ?><?php endif; ?></p><?php endforeach; ?>
<?php endif; ?></section>
<?php endif; ?>

<h2>Berita <?= esc($u['label']) ?></h2>
<?php if ($news !== []): ?>
<div class="plus-news-list">
<?php foreach ($news as $n): ?>
<a class="plus-news-item" href="<?= base_url($u['slug'] . '/berita/' . esc($n['slug'])) ?>">
<?= plus_jenjang_badge($n['jenjang'] ?? $u['slug']) ?><strong><?= esc($n['title']) ?></strong>
<span><?= esc(date('j M Y', strtotime($n['published_at'] ?? $n['created_at'] ?? 'now'))) ?></span></a>
<?php endforeach; ?></div>
<p><a href="<?= base_url($u['slug'] . '/berita') ?>">Semua berita <?= esc($u['label']) ?> →</a></p>
<?php else: ?>
<p class="plus-note">Belum ada berita <?= esc($u['label']) ?> yang diterbitkan.</p>
<p><a class="plus-btn" href="<?= base_url('news') ?>">Lihat berita Yayasan</a></p>
<?php endif; ?>

<?php if ($events !== []): ?>
<h2>Agenda <?= esc($u['label']) ?></h2>
<div class="plus-cards">
<?php foreach ($events as $ev): ?>
<div class="plus-info-card"><span class="plus-info-label"><?= esc(date('j M Y', strtotime($ev['event_date']))) ?></span>
<strong><?= esc($ev['title']) ?></strong><span><?= esc($ev['location'] ?? '') ?></span></div>
<?php endforeach; ?></div>
<p><a href="<?= base_url($u['slug'] . '/agenda') ?>">Semua agenda <?= esc($u['label']) ?> →</a></p>
<?php endif; ?>

<?php if ($teachers !== []): ?>
<h2>Guru <?= esc($u['label']) ?></h2>
<div class="plus-cards">
<?php foreach ($teachers as $teacher): ?>
<div class="plus-info-card"><strong><?= esc($teacher['name']) ?></strong><span><?= esc($teacher['role'] ?? '') ?></span><?= plus_jenjang_badge($teacher['jenjang'] ?? $u['slug']) ?></div>
<?php endforeach; ?></div>
<p><a href="<?= base_url($u['slug'] . '/guru') ?>">Semua guru <?= esc($u['label']) ?> →</a></p>
<?php endif; ?>

<?php if ($achievements !== []): ?>
<h2>Prestasi <?= esc($u['label']) ?></h2>
<div class="plus-cards">
<?php foreach ($achievements as $a): ?>
<div class="plus-info-card"><?= plus_jenjang_badge($a['jenjang'] ?? $u['slug']) ?><strong><?= esc($a['achievement'] ?? '') ?></strong>
<span><?= esc($a['student_name'] ?? '') ?><?= !empty($a['year']) ? ' · ' . esc($a['year']) : '' ?></span></div>
<?php endforeach; ?></div>
<p><a href="<?= base_url($u['slug'] . '/prestasi') ?>">Semua prestasi <?= esc($u['label']) ?> →</a></p>
<?php endif; ?>

<?php if ($galleries !== []): ?>
<h2>Galeri <?= esc($u['label']) ?></h2>
<div class="plus-gallery">
<?php foreach ($galleries as $g): $img = preg_match('#^https?://#', $g['image'] ?? '') ? $g['image'] : base_url(ltrim($g['image'] ?? '', '/')); ?>
<figure><img src="<?= esc($img) ?>" alt="<?= esc($g['caption'] ?? '') ?>" loading="lazy">
<figcaption><?= plus_jenjang_badge($g['jenjang'] ?? $u['slug']) ?> <?= esc($g['caption'] ?? '') ?></figcaption></figure>
<?php endforeach; ?></div>
<p><a href="<?= base_url($u['slug'] . '/galeri') ?>">Semua galeri <?= esc($u['label']) ?> →</a></p>
<?php endif; ?>

<section class="plus-card plus-wide plus-unit-ppdb">
<h2>PPDB / SPMB <?= esc($u['name']) ?></h2>
<?php if (trim($u['ppdb_info']) !== ''): ?><div><?= nl2br(esc($u['ppdb_info'])) ?></div>
<?php else: ?><p>Informasi penerimaan peserta didik baru <?= esc($u['label']) ?> dapat ditanyakan langsung ke madrasah.</p><?php endif; ?>
<p>
<?php if (trim($u['ppdb_url']) !== ''): ?><a class="plus-btn plus-btn-gold" href="<?= esc($u['ppdb_url']) ?>" target="_blank" rel="noopener">Daftar <?= esc($u['label']) ?></a><?php endif; ?>
<?php if (trim($u['ppdb_wa']) !== ''): ?><a class="plus-btn" href="<?= esc(\App\Libraries\Plus::waLink($u['ppdb_wa'], 'Assalamualaikum, saya ingin bertanya tentang PPDB ' . $u['name'] . '.')) ?>" target="_blank" rel="noopener">WhatsApp Panitia</a><?php endif; ?>
<a class="plus-btn" href="<?= base_url($u['slug'] . '/ppdb') ?>">Info PPDB <?= esc($u['label']) ?></a>
</p></section>

<div class="plus-service-links">
<a href="<?= base_url('ptsp?jenjang=' . $u['slug']) ?>">PTSP <?= esc($u['label']) ?></a>
<a href="<?= base_url('cek-kelulusan?jenjang=' . $u['slug']) ?>">Cek Kelulusan <?= esc($u['label']) ?></a>
<a href="<?= base_url('pendaftaran-alumni?jenjang=' . $u['slug']) ?>">Alumni <?= esc($u['label']) ?></a>
<a href="<?= base_url('jadwal-sholat') ?>">Jadwal Sholat</a>
<?php if (!empty($plus['plus_cbt_elearning_url'])): ?><a href="<?= esc($plus['plus_cbt_elearning_url']) ?>" target="_blank" rel="noopener">CBT &amp; E-Learning</a><?php endif; ?>
</div>
<?= $this->endSection() ?>
