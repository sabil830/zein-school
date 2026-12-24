<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($page_title) ?> - <?= esc($unit['name']) ?></title>
<meta name="description" content="<?= esc($unit['desc']) ?> Bagian dari <?= esc($site_name) ?>.">
<?= plus_css_tag() ?>
</head><body class="plus-body plus-unit-body plus-unit-<?= esc($unit['slug']) ?>">
<header class="plus-unit-header"><div class="plus-wrap">
<div class="plus-unit-top">
<a class="plus-unit-yayasan" href="<?= base_url('/') ?>">← <?= esc($site_name) ?></a>
<nav class="plus-unit-switch" aria-label="Pindah jenjang">
<?php foreach ($units as $slug => $other): ?>
<a href="<?= base_url($slug) ?>"<?= $slug === $unit['slug'] ? ' class="active" aria-current="page"' : '' ?>><?= esc($other['label']) ?></a>
<?php endforeach; ?>
</nav></div>
<a class="plus-unit-brand" href="<?= base_url($unit['slug']) ?>">
<span class="plus-unit-brand-badge"><?= esc($unit['label']) ?></span>
<span><strong><?= esc($unit['name']) ?></strong><small>Bagian dari <?= esc($site_name) ?></small></span></a>
<nav class="plus-unit-nav" aria-label="Menu <?= esc($unit['name']) ?>">
<a href="<?= base_url($unit['slug']) ?>">Beranda</a>
<a href="<?= base_url($unit['slug'] . '/profil') ?>">Profil</a>
<a href="<?= base_url($unit['slug'] . '/berita') ?>">Berita</a>
<a href="<?= base_url($unit['slug'] . '/guru') ?>">Guru</a>
<a href="<?= base_url($unit['slug'] . '/agenda') ?>">Agenda</a>
<a href="<?= base_url($unit['slug'] . '/prestasi') ?>">Prestasi</a>
<a href="<?= base_url($unit['slug'] . '/galeri') ?>">Galeri</a>
<a href="<?= base_url($unit['slug'] . '/ppdb') ?>">PPDB</a>
<a href="<?= base_url('ptsp?jenjang=' . $unit['slug']) ?>">PTSP</a>
<a href="<?= base_url('jadwal-sholat') ?>">Jadwal Sholat</a>
</nav></div></header>
<main class="plus-wrap plus-main">
<?php if (session()->getFlashdata('success')): ?><div class="plus-alert ok"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="plus-alert err"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
<?= $this->renderSection('content') ?>
</main>
<footer class="plus-footer"><div class="plus-wrap">
<div><strong><?= esc($unit['name']) ?></strong> · bagian dari <?= esc($site_name) ?></div>
<div><?= esc($contact_address) ?></div>
<div><?= esc($contact_phone) ?> · <?= esc($contact_email) ?></div>
<div class="plus-unit-footlinks">
<a href="<?= base_url('/') ?>">Website Yayasan</a>
<?php foreach ($units as $slug => $other): ?><a href="<?= base_url($slug) ?>"><?= esc($other['name']) ?></a><?php endforeach; ?>
<a href="<?= base_url($unit['slug'] . '/ppdb') ?>">PPDB <?= esc($unit['label']) ?></a>
<a href="<?= base_url('ptsp?jenjang=' . $unit['slug']) ?>">PTSP <?= esc($unit['label']) ?></a>
</div>
<div class="plus-credit">Zein School — Dikembangkan oleh Zein Group · Pondasi CMS Sekolahku v3.2.0 (MIT) oleh sekolahku.web.id</div>
</div></footer>
<?= plus_wa_float() ?>
<script defer src="<?= plus_asset_url('js/plus.js') ?>"></script>
</body></html>
