<?= $this->extend('plus/layout') ?>
<?= $this->section('content') ?>

<h1>Jadwal Sholat</h1>
<p class="plus-lead"><?= esc($city) ?> · <?= esc($date_label) ?> · Metode Kemenag RI (Subuh 20°, Isya 18°)</p>
<div class="plus-next">Berikutnya: <strong><?= esc($next['name']) ?> <?= esc($next['time']) ?> WIB</strong><?= $next['tomorrow'] ? ' (besok)' : '' ?></div>
<div class="plus-prayer-grid">
<?php foreach ($today as $name=>$time): ?>
<div class="plus-prayer <?= $name===$next['name'] && !$next['tomorrow'] ? 'active':'' ?>"><span><?= esc($name) ?></span><strong><?= esc($time) ?></strong></div>
<?php endforeach; ?>
</div>
<p class="plus-note">Jadwal dihitung lokal dari koordinat wilayah, tanpa API luar. Untuk kepastian, ikuti pengumuman masjid/madrasah setempat.</p>

<?= $this->endSection() ?>
