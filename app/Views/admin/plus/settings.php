<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h4>Pengaturan Plus</h4>
<p class="text-body-tertiary">WhatsApp melayang, pintu CBT &amp; E-Learning, jadwal sholat, dan kartu info homepage.</p>
<form method="post" action="/admin/plus/pengaturan" class="card" enctype="multipart/form-data"><div class="card-body row g-3">
<?= csrf_field() ?>
<div class="col-md-6"><h6>WhatsApp Melayang</h6>
<div class="form-check mb-2"><input type="checkbox" name="plus_wa_enabled" value="1" <?= ($plus['plus_wa_enabled']??'1')==='1'?'checked':'' ?> class="form-check-input" id="wae"><label class="form-check-label" for="wae">Tampilkan tombol WhatsApp melayang</label></div>
<label class="form-label">Nomor WhatsApp madrasah</label>
<input name="plus_wa_number" class="form-control mb-2" value="<?= esc($plus['plus_wa_number']) ?>" placeholder="085229664661">
<label class="form-label">Pesan awal</label>
<input name="plus_wa_message" class="form-control" value="<?= esc($plus['plus_wa_message']) ?>"></div>
<div class="col-md-6"><h6>Pintu CBT &amp; E-Learning</h6>
<p class="small text-body-tertiary">CBT dan e-learning satu aplikasi, jadi pintunya satu tombol &ldquo;CBT &amp; E-Learning&rdquo;. Kosongkan URL untuk menyembunyikan tombolnya.</p>
<label class="form-label">URL CBT &amp; E-Learning</label>
<input name="plus_cbt_elearning_url" class="form-control" value="<?= esc($plus['plus_cbt_elearning_url']) ?>" placeholder="https://cbt.sekolah.sch.id"></div>
<div class="col-md-6"><h6>Jadwal Sholat (metode Kemenag)</h6>
<label class="form-label">Nama wilayah</label>
<input name="plus_prayer_city" class="form-control mb-2" value="<?= esc($plus['plus_prayer_city']) ?>">
<div class="row g-2">
<div class="col"><label class="form-label">Lintang</label><input name="plus_prayer_lat" class="form-control" value="<?= esc($plus['plus_prayer_lat']) ?>"></div>
<div class="col"><label class="form-label">Bujur</label><input name="plus_prayer_lng" class="form-control" value="<?= esc($plus['plus_prayer_lng']) ?>"></div>
<div class="col"><label class="form-label">Zona (UTC+)</label><input name="plus_prayer_tz" class="form-control" value="<?= esc($plus['plus_prayer_tz']) ?>"></div>
</div></div>
<div class="col-md-6"><h6>Kartu Info Homepage</h6>
<label class="form-label">Status PPDB/SPMB</label>
<input name="plus_spmb_status" class="form-control mb-2" value="<?= esc($plus['plus_spmb_status']) ?>">
<label class="form-label">Akreditasi</label>
<input name="plus_accreditation" class="form-control" value="<?= esc($plus['plus_accreditation']) ?>" placeholder="mis. B"></div>
<div class="col-12"><hr><h5>Sambutan Ketua Yayasan &amp; Profil Yayasan</h5>
<p class="small text-body-tertiary">Blok sambutan di homepage hanya tampil bila nama atau teks sambutan diisi. Kosongkan untuk menyembunyikannya.</p></div>
<div class="col-md-6"><label class="form-label">Nama Ketua Yayasan</label>
<input name="plus_yayasan_chair_name" class="form-control mb-2" value="<?= esc($yayasan['chair_name'] ?? '') ?>" placeholder="Diisi admin">
<label class="form-label">Foto Ketua Yayasan (unggah JPG/PNG/WEBP maks 2 MB)</label>
<input type="file" name="plus_yayasan_chair_photo_file" class="form-control mb-2" accept=".jpg,.jpeg,.png,.webp">
<label class="form-label">atau URL/path foto</label>
<input name="plus_yayasan_chair_photo" class="form-control" value="<?= esc($yayasan['chair_photo'] ?? '') ?>" placeholder="uploads/yayasan/ketua.jpg"></div>
<div class="col-md-6"><label class="form-label">Teks Sambutan Ketua Yayasan</label>
<textarea name="plus_yayasan_chair_greeting" class="form-control" rows="7" placeholder="Assalamu'alaikum warahmatullahi wabarakatuh..."><?= esc($yayasan['chair_greeting'] ?? '') ?></textarea></div>
<div class="col-md-6"><label class="form-label">Sejarah Yayasan</label>
<textarea name="plus_yayasan_history" class="form-control" rows="4"><?= esc($yayasan['history'] ?? '') ?></textarea></div>
<div class="col-md-6"><label class="form-label">Struktur / Pengurus Yayasan</label>
<textarea name="plus_yayasan_structure" class="form-control" rows="4" placeholder="Ketua: ...&#10;Sekretaris: ..."><?= esc($yayasan['structure'] ?? '') ?></textarea></div>
<div class="col-md-6"><label class="form-label">Visi Yayasan</label>
<textarea name="plus_yayasan_visi" class="form-control" rows="3"><?= esc($yayasan['visi'] ?? '') ?></textarea></div>
<div class="col-md-6"><label class="form-label">Misi Yayasan</label>
<textarea name="plus_yayasan_misi" class="form-control" rows="3"><?= esc($yayasan['misi'] ?? '') ?></textarea></div>

<?php foreach (($units ?? []) as $slug => $u): ?>
<div class="col-12"><hr><h5><?= plus_jenjang_badge($slug) ?> <?= esc($u['name']) ?> <span class="text-body-tertiary small">(/<?= $slug ?>)</span></h5></div>
<div class="col-md-4"><label class="form-label">Nama jenjang</label>
<input name="plus_jenjang_<?= $slug ?>_name" class="form-control mb-2" value="<?= esc($u['name']) ?>">
<label class="form-label">Keterangan singkat</label>
<input name="plus_jenjang_<?= $slug ?>_desc" class="form-control mb-2" value="<?= esc($u['desc']) ?>">
<label class="form-label">Nama kepala madrasah</label>
<input name="plus_jenjang_<?= $slug ?>_head" class="form-control mb-2" value="<?= esc($u['head']) ?>" placeholder="Diisi admin">
<label class="form-label">Jabatan kepala</label>
<input name="plus_jenjang_<?= $slug ?>_head_role" class="form-control" value="<?= esc($u['head_role']) ?>"></div>
<div class="col-md-4"><label class="form-label">Sambutan kepala <?= esc($u['label']) ?></label>
<textarea name="plus_jenjang_<?= $slug ?>_greeting" class="form-control" rows="6"><?= esc($u['greeting']) ?></textarea></div>
<div class="col-md-4"><label class="form-label">Visi <?= esc($u['label']) ?></label>
<textarea name="plus_jenjang_<?= $slug ?>_visi" class="form-control mb-2" rows="2"><?= esc($u['visi']) ?></textarea>
<label class="form-label">Misi <?= esc($u['label']) ?></label>
<textarea name="plus_jenjang_<?= $slug ?>_misi" class="form-control mb-2" rows="2"><?= esc($u['misi']) ?></textarea>
<label class="form-label">Program <?= esc($u['label']) ?></label>
<textarea name="plus_jenjang_<?= $slug ?>_programs" class="form-control" rows="2"><?= esc($u['programs']) ?></textarea></div>
<div class="col-md-3"><label class="form-label">Statistik siswa</label>
<input name="plus_jenjang_<?= $slug ?>_stats_siswa" class="form-control" value="<?= esc($u['stats_siswa']) ?>" placeholder="mis. 240"></div>
<div class="col-md-3"><label class="form-label">Statistik guru</label>
<input name="plus_jenjang_<?= $slug ?>_stats_guru" class="form-control" value="<?= esc($u['stats_guru']) ?>"></div>
<div class="col-md-3"><label class="form-label">Statistik prestasi</label>
<input name="plus_jenjang_<?= $slug ?>_stats_prestasi" class="form-control" value="<?= esc($u['stats_prestasi']) ?>"></div>
<div class="col-md-3"><label class="form-label">Statistik alumni</label>
<input name="plus_jenjang_<?= $slug ?>_stats_alumni" class="form-control" value="<?= esc($u['stats_alumni']) ?>"></div>
<div class="col-md-4"><label class="form-label">Info PPDB <?= esc($u['label']) ?></label>
<textarea name="plus_jenjang_<?= $slug ?>_ppdb_info" class="form-control" rows="3" placeholder="Jadwal, syarat, biaya..."><?= esc($u['ppdb_info']) ?></textarea></div>
<div class="col-md-4"><label class="form-label">Link pendaftaran PPDB <?= esc($u['label']) ?></label>
<input name="plus_jenjang_<?= $slug ?>_ppdb_url" class="form-control" value="<?= esc($u['ppdb_url']) ?>" placeholder="https://..."></div>
<div class="col-md-4"><label class="form-label">WhatsApp panitia PPDB <?= esc($u['label']) ?></label>
<input name="plus_jenjang_<?= $slug ?>_ppdb_wa" class="form-control" value="<?= esc($u['ppdb_wa']) ?>" placeholder="0852xxxxxxxx"></div>
<?php endforeach; ?>

<div class="col-12"><button class="btn btn-primary" type="submit">Simpan Pengaturan Plus</button></div>
</div></form>

<?= $this->endSection() ?>
