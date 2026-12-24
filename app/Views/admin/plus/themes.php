<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php if (!empty($success)): ?><div class="alert alert-success"><?= esc($success) ?></div><?php endif; ?>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= esc($error) ?></div><?php endif; ?>

<div class="card mb-4"><div class="card-header"><strong>Import Tema (.zip)</strong></div><div class="card-body">
<p class="text-muted">CMS Sekolahku v3.2.0 bawaan hanya bisa menambah tema lewat folder manual. Fitur Plus ini menerima zip tema v3
(struktur <code>app/Views/themes/&lt;nama&gt;/theme.json</code> + <code>public/themes/&lt;nama&gt;/</code>, seperti Tema Madya,
atau folder tema sederhana <code>&lt;nama&gt;/theme.json</code>). Maksimal 15 MB. File di luar struktur tema diabaikan,
path berbahaya dan PHP di folder publik ditolak. <strong>Tema CMS Sekolahku v2 (mis. Barka) tidak kompatibel</strong> —
strukturnya berbeda; penerus Barka untuk v3 adalah Tema Madya dari pengembang yang sama (silirdev).</p>
<form method="post" action="<?= base_url('admin/plus/tema/import') ?>" enctype="multipart/form-data" class="d-flex gap-2 flex-wrap">
<?= csrf_field() ?>
<input type="file" name="theme_zip" accept=".zip" class="form-control" style="max-width:420px" required>
<button class="btn btn-primary">Import Tema</button>
</form>
</div></div>

<div class="card"><div class="card-header"><strong>Tema Terpasang</strong></div><div class="card-body">
<div class="row g-3">
<?php foreach ($themes as $t): ?>
<div class="col-md-4"><div class="card h-100 <?= $active === $t['name'] ? 'border-success' : '' ?>"><div class="card-body">
<h5><?= esc($t['title']) ?> <?php if ($active === $t['name']): ?><span class="badge bg-success">Aktif</span><?php endif; ?></h5>
<p class="text-muted small mb-2"><?= esc($t['description']) ?></p>
<p class="small mb-3">Folder: <code><?= esc($t['name']) ?></code><?= $t['version'] ? ' · v' . esc($t['version']) : '' ?></p>
<?php if ($active !== $t['name']): ?>
<form method="post" action="<?= base_url('admin/plus/tema/aktifkan/' . $t['name']) ?>"><?= csrf_field() ?>
<button class="btn btn-sm btn-outline-primary">Aktifkan</button></form>
<?php endif; ?>
</div></div></div>
<?php endforeach; ?>
</div>
<p class="text-muted small mt-3 mb-0">Tema juga bisa diganti dari Pengaturan → Tema Tampilan seperti bawaan.</p>
</div></div>
<?= $this->endSection() ?>
