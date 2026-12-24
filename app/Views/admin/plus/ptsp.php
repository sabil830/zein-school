<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
<h4 class="mb-0">PTSP Online</h4>
<form method="get" class="d-flex gap-2">
<select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
<option value="">Semua status</option>
<?php foreach ($statuses as $s): ?><option value="<?= esc($s) ?>" <?= $status===$s?'selected':'' ?>><?= esc($s) ?></option><?php endforeach; ?>
</select>
<select name="jenjang" class="form-select form-select-sm" onchange="this.form.submit()">
<option value="">Semua jenjang</option>
<?php foreach (\App\Libraries\Plus::JENJANG as $k => $m): ?><option value="<?= $k ?>" <?= ($jenjang ?? '')===$k?'selected':'' ?>><?= esc($m['label']) ?></option><?php endforeach; ?>
</select></form></div>
<div class="card"><div class="table-responsive"><table class="table table-crud mb-0">
<thead><tr><th>Kode</th><th>Jenjang</th><th>Layanan</th><th>Nama</th><th>WhatsApp</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
<tbody>
<?php if ($rows===[]): ?><tr><td colspan="8" class="text-center text-body-tertiary py-4">Belum ada pengajuan.</td></tr><?php endif; ?>
<?php foreach ($rows as $r): ?><tr>
<td><code><?= esc($r['code']) ?></code></td><td><?= plus_jenjang_badge($r['jenjang'] ?? 'yayasan') ?></td><td><?= esc($r['service']) ?></td><td><?= esc($r['name']) ?></td>
<td><?= esc($r['whatsapp']) ?></td>
<td><span class="badge bg-secondary"><?= esc($r['status']) ?></span></td>
<td><?= esc($r['created_at']) ?></td>
<td class="text-end"><a class="btn btn-sm btn-outline-primary" href="/admin/plus/ptsp/<?= (int)$r['id'] ?>">Detail</a></td>
</tr><?php endforeach; ?>
</tbody></table></div></div>

<?= $this->endSection() ?>
