<?= $this->extend('plus/layout') ?>
<?= $this->section('content') ?>

<h1>PTSP Online</h1>
<p class="plus-lead">Pelayanan Terpadu Satu Pintu <?= esc($site_name) ?>. Isi formulir di bawah, simpan kode registrasinya, lalu cek status pengajuan Anda.</p>
<?php if (!empty($result_code)): ?><div class="plus-alert ok">Kode registrasi Anda: <strong><?= esc($result_code) ?></strong> — <a href="<?= base_url('ptsp/cek') ?>">cek status di sini</a>.</div><?php endif; ?>
<form class="plus-form" method="post" action="<?= base_url('ptsp/kirim') ?>" enctype="multipart/form-data">
<?= csrf_field() ?>
<input type="text" name="website" class="plus-honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
<label>Jenis layanan
<select name="service" required><option value="">— Pilih layanan —</option>
<?php foreach ($services as $s): ?><option value="<?= esc($s) ?>" <?= old('service')===$s?'selected':'' ?>><?= esc($s) ?></option><?php endforeach; ?>
</select></label>
<label>Jenjang tujuan<?= plus_jenjang_select('jenjang', old('jenjang') ?: ($jenjang ?? 'yayasan')) ?></label>
<label>Nama lengkap<input type="text" name="name" required maxlength="120" value="<?= esc(old('name')) ?>" placeholder="Nama Anda"></label>
<label>Nomor WhatsApp aktif<input type="tel" name="whatsapp" required maxlength="20" value="<?= esc(old('whatsapp')) ?>" placeholder="0852xxxxxxxx"></label>
<label>Keperluan / keterangan<textarea name="message" required rows="5" maxlength="2000" placeholder="Jelaskan keperluan Anda"><?= esc(old('message')) ?></textarea></label>
<label>Lampiran (opsional, PDF/JPG/PNG maks 2 MB)<input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png"></label>
<button class="plus-btn" type="submit">Kirim Pengajuan</button>
</form>
<p><a href="<?= base_url('ptsp/cek') ?>">Sudah pernah mengajukan? Cek status pengajuan →</a></p>

<?= $this->endSection() ?>
