<?php
// Pilihan jenjang untuk form admin konten (berita/agenda/prestasi/galeri/program).
// Guru: centang beberapa jenjang bila mengajar di lebih dari satu sekolah.
$__current = $item['jenjang'] ?? 'yayasan';
?>
<div class="mb-3">
  <label class="form-label">Jenjang</label>
  <?php if (!empty($jenjang_multi)): $selected = explode(',', (string) $__current); ?>
    <div class="d-flex flex-wrap gap-3">
      <?php foreach (\App\Libraries\Plus::JENJANG as $key => $meta): ?>
      <label class="form-check">
        <input type="checkbox" class="form-check-input" name="jenjang[]" value="<?= $key ?>"
               <?= in_array($key, $selected, true) ? 'checked' : '' ?>>
        <span class="form-check-label"><?= plus_jenjang_badge($key) ?></span>
      </label>
      <?php endforeach; ?>
    </div>
    <div class="form-text">Centang semua jenjang tempat guru ini mengajar.</div>
  <?php else: ?>
    <select name="jenjang" class="form-select">
      <?php foreach (\App\Libraries\Plus::JENJANG as $key => $meta): ?>
      <option value="<?= $key ?>" <?= $__current === $key ? 'selected' : '' ?>>
        <?= $key === 'yayasan' ? 'Yayasan (umum)' : esc(\App\Libraries\Plus::UNITS[$key]['name']) ?>
      </option>
      <?php endforeach; ?>
    </select>
  <?php endif; ?>
</div>
