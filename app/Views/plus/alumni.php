<?= $this->extend('plus/layout') ?>
<?= $this->section('content') ?>

<h1>Pendaftaran Alumni</h1>
<p class="plus-lead">Alumni <?= esc($site_name) ?>, daftarkan diri agar tetap terhubung dengan madrasah.</p>
<form class="plus-form" method="post" action="<?= base_url('pendaftaran-alumni/kirim') ?>">
<?= csrf_field() ?>
<input type="text" name="website" class="plus-honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
<label>Nama lengkap<input type="text" name="name" required maxlength="120" value="<?= esc(old('name')) ?>"></label>
<label>Jenjang asal<?= plus_jenjang_select('jenjang', old('jenjang') ?: ($jenjang ?? 'mts'), false) ?></label>
<label>Tahun lulus<input type="number" name="grad_year" required min="1970" max="2100" value="<?= esc(old('grad_year')) ?>" placeholder="2024"></label>
<label>Nomor WhatsApp<input type="tel" name="whatsapp" required maxlength="20" value="<?= esc(old('whatsapp')) ?>" placeholder="0852xxxxxxxx"></label>
<label>Pekerjaan / kuliah sekarang<input type="text" name="occupation" maxlength="160" value="<?= esc(old('occupation')) ?>"></label>
<label>Alamat sekarang<textarea name="address" rows="3" maxlength="255"><?= esc(old('address')) ?></textarea></label>
<button class="plus-btn" type="submit">Daftar Alumni</button>
</form>

<?= $this->endSection() ?>
