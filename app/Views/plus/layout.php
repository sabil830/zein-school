<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($page_title) ?> - <?= esc($site_name) ?></title>
<?= plus_css_tag() ?>
</head><body class="plus-body">
<header class="plus-header"><div class="plus-wrap">
<a class="plus-brand" href="<?= base_url('/') ?>"><?= esc($site_name) ?></a>
<nav class="plus-nav">
<a href="<?= base_url('/') ?>">Beranda</a><a href="<?= base_url('profil-yayasan') ?>">Profil Yayasan</a><a href="<?= base_url('mdt') ?>">MDT</a><a href="<?= base_url('mts') ?>">MTs</a><a href="<?= base_url('ma') ?>">MA</a><a href="<?= base_url('ppdb') ?>">PPDB</a><a href="<?= base_url('ptsp') ?>">PTSP</a>
<a href="<?= base_url('jadwal-sholat') ?>">Jadwal Sholat</a>
<a href="<?= base_url('cek-kelulusan') ?>">Cek Kelulusan</a>
<a href="<?= base_url('pendaftaran-alumni') ?>">Alumni</a>
<a href="<?= base_url('news') ?>">Berita</a>
</nav></div></header>
<main class="plus-wrap plus-main">
<?php if (session()->getFlashdata('success')): ?><div class="plus-alert ok"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="plus-alert err"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
<?= $this->renderSection('content') ?>
</main>
<footer class="plus-footer"><div class="plus-wrap">
<div><?= esc($site_name) ?> · <?= esc($contact_address) ?></div>
<div><?= esc($contact_phone) ?> · <?= esc($contact_email) ?></div>
<div class="plus-credit">Zein School — Dikembangkan oleh Zein Group · Pondasi CMS Sekolahku v3.2.0 (MIT) oleh sekolahku.web.id</div>
</div></footer>
<?= plus_wa_float() ?>
<script defer src="<?= plus_asset_url('js/plus.js') ?>"></script>
</body></html>
