<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<a href="/admin/plus/ptsp" class="btn btn-sm btn-outline-secondary mb-3">← Kembali</a>
<h4>Detail Pengajuan <?= esc($row['code']) ?></h4>
<div class="card mb-3"><div class="card-body">
<table class="table mb-0">
<tr><th style="width:200px">Jenjang</th><td><?= plus_jenjang_badge($row['jenjang'] ?? 'yayasan') ?></td></tr>
<tr><th>Layanan</th><td><?= esc($row['service']) ?></td></tr>
<tr><th>Nama</th><td><?= esc($row['name']) ?></td></tr>
<tr><th>WhatsApp</th><td><?= esc($row['whatsapp']) ?>
<a class="btn btn-sm btn-success ms-2" target="_blank" rel="noopener" href="<?= esc(\App\Libraries\Plus::waLink($row['whatsapp'], 'Assalamualaikum ' . $row['name'] . ', terkait pengajuan PTSP ' . $row['code'] . ' (' . $row['service'] . '): ')) ?>">Balas via WhatsApp</a></td></tr>
<tr><th>Keperluan</th><td><?= nl2br(esc($row['message'])) ?></td></tr>
<tr><th>Lampiran</th><td><?php if (!empty($row['attachment'])): ?><a href="/admin/plus/ptsp/<?= (int)$row['id'] ?>/lampiran">Unduh lampiran</a><?php else: ?>-<?php endif; ?></td></tr>
<tr><th>Diajukan</th><td><?= esc($row['created_at']) ?></td></tr>
<tr><th>Status sekarang</th><td><span class="badge bg-secondary"><?= esc($row['status']) ?></span></td></tr>
</table></div></div>
<div class="card"><div class="card-body">
<form method="post" action="/admin/plus/ptsp/<?= (int)$row['id'] ?>/update">
<?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Ubah status</label>
<select name="status" class="form-select">
<?php foreach ($statuses as $s): ?><option value="<?= esc($s) ?>" <?= $row['status']===$s?'selected':'' ?>><?= esc($s) ?></option><?php endforeach; ?>
</select></div>
<div class="mb-3"><label class="form-label">Catatan petugas (terlihat pemohon saat cek status)</label>
<textarea name="admin_note" class="form-control" rows="3" maxlength="1000"><?= esc($row['admin_note'] ?? '') ?></textarea></div>
<button class="btn btn-primary" type="submit">Simpan</button>
</form>
<form method="post" action="/admin/plus/ptsp/<?= (int)$row['id'] ?>/delete" class="mt-3" onsubmit="return confirm('Hapus pengajuan ini?')">
<?= csrf_field() ?><button class="btn btn-outline-danger btn-sm" type="submit">Hapus pengajuan</button></form>
</div></div>

<?= $this->endSection() ?>
