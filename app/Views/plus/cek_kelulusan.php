<?= $this->extend('plus/layout') ?>
<?= $this->section('content') ?>

<h1>Cek Kelulusan</h1>
<p class="plus-lead">Pilih jenjang, lalu masukkan NISN dan tanggal lahir untuk melihat hasil kelulusan.</p>
<?php if (!empty($error)): ?><div class="plus-alert err"><?= esc($error) ?></div><?php endif; ?>
<form class="plus-form" method="post" action="<?= base_url('cek-kelulusan') ?>">
<?= csrf_field() ?>
<label>Jenjang<?= plus_jenjang_select('jenjang', $jenjang ?? 'mts', false) ?></label>
<label>NISN<input type="text" name="nisn" required inputmode="numeric" maxlength="20" placeholder="0012345678"></label>
<label>Tanggal lahir<input type="date" name="birth_date" required></label>
<button class="plus-btn" type="submit">Cek Kelulusan</button>
</form>
<?php if ($searched && $result): ?>
<div class="plus-card plus-grad">
<div class="plus-status status-selesai"><?= esc($result['status']) ?></div>
<h2><?= esc($result['name']) ?></h2>
<table class="plus-table">
<tr><th>Jenjang</th><td><?= plus_jenjang_badge($result['jenjang'] ?? 'yayasan') ?></td></tr>
<tr><th>NISN</th><td><?= esc($result['nisn']) ?></td></tr>
<tr><th>Kelas</th><td><?= esc($result['class_name'] ?? '-') ?></td></tr>
<tr><th>Tahun</th><td><?= esc($result['grad_year'] ?? '-') ?></td></tr>
<?php if (!empty($result['note'])): ?><tr><th>Catatan</th><td><?= esc($result['note']) ?></td></tr><?php endif; ?>
</table>
<?php if (!empty($result['is_sample'])): ?><p class="plus-note">Ini data contoh untuk pengujian, bukan data kelulusan asli.</p><?php endif; ?>
</div>
<?php elseif ($searched && empty($error)): ?>
<div class="plus-alert err">Data tidak ditemukan. Periksa NISN dan tanggal lahir, atau hubungi madrasah.</div>
<?php endif; ?>

<?= $this->endSection() ?>
