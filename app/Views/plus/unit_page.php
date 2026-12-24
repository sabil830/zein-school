<?= $this->extend('plus/unit_layout') ?>
<?= $this->section('content') ?>
<?php $u = $unit; ?>
<p><?= plus_jenjang_badge($u['slug']) ?></p>
<h1><?= esc($page_heading) ?></h1>
<p class="plus-lead"><?= esc($page_lead) ?></p>

<?php if ($page === 'profil'): ?>
<?php $stats = array_filter([
    'Siswa' => $u['stats_siswa'], 'Guru & Tendik' => $u['stats_guru'],
    'Prestasi' => $u['stats_prestasi'], 'Alumni' => $u['stats_alumni'],
], static fn ($v) => trim((string) $v) !== '' && trim((string) $v) !== '0'); ?>
<?php if ($stats !== []): ?><div class="plus-cards">
<?php foreach ($stats as $label => $value): ?><div class="plus-info-card"><span class="plus-info-label"><?= esc($label) ?></span><strong><?= esc($value) ?></strong></div><?php endforeach; ?>
</div><?php endif; ?>
<?php if (trim($u['head']) !== '' || trim($u['greeting']) !== ''): ?>
<section class="plus-card plus-wide"><h2>Sambutan <?= esc($u['head_role']) ?></h2>
<?php if (trim($u['head']) !== ''): ?><p><strong><?= esc($u['head']) ?></strong> — <?= esc($u['head_role']) ?> <?= esc($u['name']) ?></p><?php endif; ?>
<?php if (trim($u['greeting']) !== ''): ?><div><?= nl2br(esc($u['greeting'])) ?></div><?php endif; ?></section>
<?php endif; ?>
<?php if (trim($u['visi']) !== '' || trim($u['misi']) !== '' || trim($u['programs']) !== '' || $programs_list !== []): ?>
<section class="plus-card plus-wide">
<?php if (trim($u['visi']) !== ''): ?><h2>Visi</h2><div><?= nl2br(esc($u['visi'])) ?></div><?php endif; ?>
<?php if (trim($u['misi']) !== ''): ?><h2>Misi</h2><div><?= nl2br(esc($u['misi'])) ?></div><?php endif; ?>
<?php if (trim($u['programs']) !== '' || $programs_list !== []): ?><h2>Program <?= esc($u['label']) ?></h2>
<?php if (trim($u['programs']) !== ''): ?><div><?= nl2br(esc($u['programs'])) ?></div><?php endif; ?>
<?php foreach ($programs_list as $prog): ?><p><strong><?= esc($prog['title']) ?></strong><?php if (!empty($prog['description'])): ?> — <?= esc($prog['description']) ?><?php endif; ?></p><?php endforeach; ?>
<?php endif; ?></section>
<?php endif; ?>
<p><a class="plus-btn" href="<?= base_url($u['slug'] . '/ppdb') ?>">PPDB <?= esc($u['label']) ?></a>
<a class="plus-btn plus-btn-gold" href="<?= base_url('ptsp?jenjang=' . $u['slug']) ?>">PTSP <?= esc($u['label']) ?></a></p>

<?php elseif ($page === 'berita'): ?>
<?php if ($news !== []): ?><div class="plus-news-list">
<?php foreach ($news as $n): ?><a class="plus-news-item" href="<?= base_url($u['slug'] . '/berita/' . esc($n['slug'])) ?>">
<?= plus_jenjang_badge($n['jenjang'] ?? $u['slug']) ?><strong><?= esc($n['title']) ?></strong>
<span><?= esc(date('j M Y', strtotime($n['published_at'] ?? $n['created_at'] ?? 'now'))) ?></span></a><?php endforeach; ?>
</div>
<?php else: ?><p class="plus-note">Belum ada berita <?= esc($u['label']) ?> yang diterbitkan.</p>
<p><a class="plus-btn" href="<?= base_url('news') ?>">Lihat berita Yayasan</a></p><?php endif; ?>

<?php elseif ($page === 'guru'): ?>
<?php if ($teachers !== []): ?><div class="plus-cards">
<?php foreach ($teachers as $teacher): ?><div class="plus-info-card"><strong><?= esc($teacher['name']) ?></strong>
<span><?= esc($teacher['role'] ?? '') ?></span><?= plus_jenjang_badge($teacher['jenjang'] ?? $u['slug']) ?></div><?php endforeach; ?>
</div><?php else: ?><p class="plus-note">Data guru <?= esc($u['label']) ?> belum diterbitkan.</p><?php endif; ?>

<?php elseif ($page === 'agenda'): ?>
<?php if ($events !== []): ?><div class="plus-cards">
<?php foreach ($events as $ev): ?><div class="plus-info-card"><span class="plus-info-label"><?= esc(date('j M Y', strtotime($ev['event_date']))) ?><?= !empty($ev['event_time']) ? ' · ' . esc($ev['event_time']) : '' ?></span>
<strong><?= esc($ev['title']) ?></strong><span><?= esc($ev['location'] ?? '') ?></span>
<?php if (!empty($ev['description'])): ?><span><?= esc($ev['description']) ?></span><?php endif; ?></div><?php endforeach; ?>
</div><?php else: ?><p class="plus-note">Belum ada agenda <?= esc($u['label']) ?> yang diterbitkan.</p><?php endif; ?>

<?php elseif ($page === 'prestasi'): ?>
<?php if ($achievements !== []): ?><div class="plus-cards">
<?php foreach ($achievements as $a): ?><div class="plus-info-card"><?= plus_jenjang_badge($a['jenjang'] ?? $u['slug']) ?>
<strong><?= esc($a['achievement'] ?? '') ?></strong><span><?= esc($a['student_name'] ?? '') ?><?= !empty($a['year']) ? ' · ' . esc($a['year']) : '' ?></span></div><?php endforeach; ?>
</div><?php else: ?><p class="plus-note">Data prestasi <?= esc($u['label']) ?> belum diterbitkan.</p><?php endif; ?>

<?php elseif ($page === 'galeri'): ?>
<?php if ($galleries !== []): ?><div class="plus-gallery">
<?php foreach ($galleries as $g): $img = preg_match('#^https?://#', $g['image'] ?? '') ? $g['image'] : base_url(ltrim($g['image'] ?? '', '/')); ?>
<figure><img src="<?= esc($img) ?>" alt="<?= esc($g['caption'] ?? '') ?>" loading="lazy">
<figcaption><?= plus_jenjang_badge($g['jenjang'] ?? $u['slug']) ?> <?= esc($g['caption'] ?? '') ?></figcaption></figure><?php endforeach; ?>
</div><?php else: ?><p class="plus-note">Galeri <?= esc($u['label']) ?> belum diterbitkan.</p><?php endif; ?>

<?php elseif ($page === 'ppdb'): ?>
<section class="plus-card plus-wide plus-unit-ppdb">
<h2>Penerimaan Peserta Didik Baru <?= esc($u['name']) ?></h2>
<?php if (trim($u['ppdb_info']) !== ''): ?><div><?= nl2br(esc($u['ppdb_info'])) ?></div>
<?php else: ?><p>Informasi jadwal, syarat, dan tata cara pendaftaran <?= esc($u['label']) ?> dapat ditanyakan langsung ke madrasah.</p><?php endif; ?>
<p>
<?php if (trim($u['ppdb_url']) !== ''): ?><a class="plus-btn plus-btn-gold" href="<?= esc($u['ppdb_url']) ?>" target="_blank" rel="noopener">Daftar <?= esc($u['label']) ?></a><?php endif; ?>
<?php if (trim($u['ppdb_wa']) !== ''): ?><a class="plus-btn" href="<?= esc(\App\Libraries\Plus::waLink($u['ppdb_wa'], 'Assalamualaikum, saya ingin bertanya tentang PPDB ' . $u['name'] . '.')) ?>" target="_blank" rel="noopener">WhatsApp Panitia</a><?php endif; ?>
<a class="plus-btn" href="<?= base_url('ptsp?jenjang=' . $u['slug']) ?>">PTSP <?= esc($u['label']) ?></a>
</p></section>
<p class="plus-note">Jenjang lain: <?php foreach ($units as $slug => $other): if ($slug !== $u['slug']): ?><a href="<?= base_url($slug . '/ppdb') ?>">PPDB <?= esc($other['label']) ?></a> <?php endif; endforeach; ?>
· <a href="<?= base_url('ppdb') ?>">PPDB semua jenjang</a></p>
<?php endif; ?>
<?= $this->endSection() ?>
