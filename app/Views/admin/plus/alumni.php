<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
<h4 class="mb-0">Data Alumni</h4>
<a class="btn btn-success btn-sm" href="/admin/plus/alumni/export">Export CSV</a></div>
<div class="card"><div class="table-responsive"><table class="table table-crud mb-0">
<thead><tr><th>Nama</th><th>Jenjang</th><th>Lulus</th><th>WhatsApp</th><th>Pekerjaan/Kuliah</th><th>Alamat</th><th>Terdaftar</th><th></th></tr></thead><tbody>
<?php if ($rows===[]): ?><tr><td colspan="8" class="text-center text-body-tertiary py-4">Belum ada alumni terdaftar.</td></tr><?php endif; ?>
<?php foreach ($rows as $r): ?><tr>
<td><?= esc($r['name']) ?></td><td><?= plus_jenjang_badge($r['jenjang'] ?? 'yayasan') ?></td><td><?= esc($r['grad_year']) ?></td><td><?= esc($r['whatsapp']) ?></td>
<td><?= esc($r['occupation'] ?? '-') ?></td><td><?= esc($r['address'] ?? '-') ?></td><td><?= esc($r['created_at']) ?></td>
<td class="text-end"><form method="post" action="/admin/plus/alumni/<?= (int)$r['id'] ?>/delete" onsubmit="return confirm('Hapus data alumni ini?')">
<?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></td>
</tr><?php endforeach; ?>
</tbody></table></div></div>

<?= $this->endSection() ?>
