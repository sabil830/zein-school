<?= $this->extend('plus/layout') ?>
<?= $this->section('content') ?>

<h1>Cek Status PTSP</h1>
<form class="plus-form" method="get" action="<?= base_url('ptsp/cek') ?>">
<label>Kode registrasi<input type="text" name="code" required value="<?= esc($code) ?>" placeholder="PTSP-20261214-AB12CD"></label>
<label>Nomor WhatsApp saat mengajukan<input type="tel" name="whatsapp" required placeholder="0852xxxxxxxx"></label>
<button class="plus-btn" type="submit">Cek Status</button>
</form>
<?php if ($searched && $result): ?>
<div class="plus-card">
<div class="plus-status status-<?= esc(strtolower($result['status'])) ?>"><?= esc($result['status']) ?></div>
<table class="plus-table">
<tr><th>Kode</th><td><?= esc($result['code']) ?></td></tr>
<tr><th>Layanan</th><td><?= esc($result['service']) ?></td></tr>
<tr><th>Nama</th><td><?= esc($result['name']) ?></td></tr>
<tr><th>Diajukan</th><td><?= esc($result['created_at']) ?></td></tr>
<?php if (!empty($result['admin_note'])): ?><tr><th>Catatan petugas</th><td><?= esc($result['admin_note']) ?></td></tr><?php endif; ?>
</table></div>
<?php elseif ($searched): ?>
<div class="plus-alert err">Pengajuan tidak ditemukan. Periksa kembali kode registrasi dan nomor WhatsApp Anda.</div>
<?php endif; ?>

<?= $this->endSection() ?>
