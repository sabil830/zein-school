<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h4>Data Kelulusan</h4>
<p class="text-body-tertiary">Dipakai halaman publik Cek Kelulusan (NISN + tanggal lahir). Baris bertanda CONTOH adalah data uji, hapus/ganti sebelum dipakai.</p>
<div class="row g-3 mb-4">
<div class="col-md-7"><div class="card h-100"><div class="card-body">
<h6>Tambah Data</h6>
<form method="post" action="/admin/plus/kelulusan" class="row g-2">
<?= csrf_field() ?>
<div class="col-md-3"><?= plus_jenjang_select('jenjang', 'mts', false) ?></div>
<div class="col-md-3"><input name="nisn" class="form-control" placeholder="NISN" required></div>
<div class="col-md-4"><input name="name" class="form-control" placeholder="Nama siswa" required></div>
<div class="col-md-3"><input type="date" name="birth_date" class="form-control" required></div>
<div class="col-md-2"><input name="class_name" class="form-control" placeholder="Kelas"></div>
<div class="col-md-2"><input name="grad_year" class="form-control" placeholder="Tahun"></div>
<div class="col-md-3"><select name="status" class="form-select"><option>Lulus</option><option>Tidak Lulus</option></select></div>
<div class="col-md-5"><input name="note" class="form-control" placeholder="Catatan (opsional)"></div>
<div class="col-md-2"><button class="btn btn-primary w-100" type="submit">Tambah</button></div>
</form></div></div></div>
<div class="col-md-5"><div class="card h-100"><div class="card-body">
<h6>Impor CSV</h6>
<p class="small text-body-tertiary">Format kolom: nisn,nama,tanggal_lahir(YYYY-MM-DD),kelas,tahun,status,catatan,jenjang (mdt/mts/ma, opsional; kosong = MTs). Baris header boleh ada.</p>
<form method="post" action="/admin/plus/kelulusan/impor" enctype="multipart/form-data" class="d-flex gap-2">
<?= csrf_field() ?>
<input type="file" name="csv_file" class="form-control" accept=".csv" required>
<button class="btn btn-success" type="submit">Impor</button>
</form></div></div></div>
</div>
<div class="card"><div class="table-responsive"><table class="table table-crud mb-0">
<thead><tr><th>Jenjang</th><th>NISN</th><th>Nama</th><th>Tgl Lahir</th><th>Kelas</th><th>Tahun</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<td><?= plus_jenjang_badge($r['jenjang'] ?? 'yayasan') ?></td>
<td><?= esc($r['nisn']) ?><?= $r['is_sample']?' <span class="badge bg-warning text-dark">CONTOH</span>':'' ?></td>
<td><?= esc($r['name']) ?></td><td><?= esc($r['birth_date']) ?></td><td><?= esc($r['class_name'] ?? '-') ?></td>
<td><?= esc($r['grad_year'] ?? '-') ?></td><td><?= esc($r['status']) ?></td>
<td class="text-end">
<details class="d-inline-block text-start"><summary class="btn btn-sm btn-outline-primary">Edit</summary>
<form method="post" action="/admin/plus/kelulusan/<?= (int)$r['id'] ?>/update" class="p-2" style="min-width:260px">
<?= csrf_field() ?>
<?= plus_jenjang_select('jenjang', $r['jenjang'] ?? 'mts', false) ?>
<input name="nisn" class="form-control form-control-sm mb-1" value="<?= esc($r['nisn']) ?>" required>
<input name="name" class="form-control form-control-sm mb-1" value="<?= esc($r['name']) ?>" required>
<input type="date" name="birth_date" class="form-control form-control-sm mb-1" value="<?= esc($r['birth_date']) ?>" required>
<input name="class_name" class="form-control form-control-sm mb-1" value="<?= esc($r['class_name'] ?? '') ?>" placeholder="Kelas">
<input name="grad_year" class="form-control form-control-sm mb-1" value="<?= esc($r['grad_year'] ?? '') ?>" placeholder="Tahun">
<select name="status" class="form-select form-select-sm mb-1"><option <?= $r['status']==='Lulus'?'selected':'' ?>>Lulus</option><option <?= $r['status']==='Tidak Lulus'?'selected':'' ?>>Tidak Lulus</option></select>
<input name="note" class="form-control form-control-sm mb-1" value="<?= esc($r['note'] ?? '') ?>" placeholder="Catatan">
<button class="btn btn-sm btn-primary w-100" type="submit">Simpan</button></form></details>
<form method="post" action="/admin/plus/kelulusan/<?= (int)$r['id'] ?>/delete" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
<?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form>
</td></tr><?php endforeach; ?>
</tbody></table></div></div>

<?= $this->endSection() ?>
