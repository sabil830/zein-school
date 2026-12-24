<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h4>Slider Hero</h4>
<p class="text-body-tertiary">Gambar berganti otomatis di homepage, tampil di semua tema.</p>
<div class="card mb-4"><div class="card-body">
<h6>Tambah Slide</h6>
<form method="post" action="/admin/plus/slides" enctype="multipart/form-data" class="row g-2">
<?= csrf_field() ?>
<div class="col-md-4"><input name="title" class="form-control" placeholder="Judul slide" maxlength="160"></div>
<div class="col-md-4"><input name="subtitle" class="form-control" placeholder="Subjudul" maxlength="255"></div>
<div class="col-md-2"><input name="button_text" class="form-control" placeholder="Teks tombol" maxlength="60"></div>
<div class="col-md-2"><input name="button_url" class="form-control" placeholder="URL tombol (mis. ptsp)"></div>
<div class="col-md-4"><input type="file" name="image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
<div class="col-md-4"><input name="image_url" class="form-control" placeholder="atau path/URL gambar"></div>
<div class="col-md-2"><input type="number" name="sort_order" class="form-control" value="0" title="Urutan"></div>
<div class="col-md-2 form-check align-self-center"><input type="checkbox" name="is_active" value="1" checked class="form-check-input" id="sa"><label class="form-check-label" for="sa">Aktif</label></div>
<div class="col-12"><button class="btn btn-primary" type="submit">Tambah Slide</button></div>
</form></div></div>
<?php foreach ($rows as $r): ?>
<div class="card mb-3"><div class="card-body">
<form method="post" action="/admin/plus/slides/<?= (int)$r['id'] ?>/update" enctype="multipart/form-data" class="row g-2 align-items-center">
<?= csrf_field() ?>
<div class="col-md-2"><img src="<?= esc(preg_match('#^https?://#',$r['image'])?$r['image']:base_url(ltrim($r['image'],'/'))) ?>" class="img-fluid rounded" alt=""></div>
<div class="col-md-3"><input name="title" class="form-control" value="<?= esc($r['title']) ?>" maxlength="160">
<input name="subtitle" class="form-control mt-1" value="<?= esc($r['subtitle']) ?>" maxlength="255"></div>
<div class="col-md-2"><input name="button_text" class="form-control" value="<?= esc($r['button_text']) ?>" placeholder="Teks tombol">
<input name="button_url" class="form-control mt-1" value="<?= esc($r['button_url']) ?>" placeholder="URL tombol"></div>
<div class="col-md-2"><input type="file" name="image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
<input name="image_url" class="form-control mt-1" placeholder="atau path gambar baru"></div>
<div class="col-md-1"><input type="number" name="sort_order" class="form-control" value="<?= (int)$r['sort_order'] ?>" title="Urutan"></div>
<div class="col-md-1 form-check"><input type="checkbox" name="is_active" value="1" <?= $r['is_active']?'checked':'' ?> class="form-check-input"><label class="form-check-label">Aktif</label></div>
<div class="col-md-1 d-grid gap-1"><button class="btn btn-sm btn-primary" type="submit">Simpan</button></div>
</form>
<form method="post" action="/admin/plus/slides/<?= (int)$r['id'] ?>/delete" onsubmit="return confirm('Hapus slide ini?')" class="mt-2">
<?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form>
</div></div>
<?php endforeach; ?>

<?= $this->endSection() ?>
