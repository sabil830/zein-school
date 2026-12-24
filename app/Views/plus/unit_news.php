<?= $this->extend('plus/unit_layout') ?>
<?= $this->section('content') ?>
<?php $u = $unit; $n = $article; ?>
<p><a href="<?= base_url($u['slug'] . '/berita') ?>">← Berita <?= esc($u['label']) ?></a></p>
<article class="plus-unit-article">
<p><?= plus_jenjang_badge($n['jenjang'] ?? $u['slug']) ?></p>
<h1><?= esc($n['title']) ?></h1>
<p class="plus-note"><?= esc(date('j M Y', strtotime($n['published_at'] ?? $n['created_at'] ?? 'now'))) ?><?= !empty($n['author']) ? ' · ' . esc($n['author']) : '' ?></p>
<?php if (!empty($n['image'])): $img = preg_match('#^https?://#', $n['image']) ? $n['image'] : base_url(ltrim($n['image'], '/')); ?>
<p><img class="plus-unit-article-img" src="<?= esc($img) ?>" alt="<?= esc($n['title']) ?>"></p>
<?php endif; ?>
<div class="plus-unit-article-body"><?= $n['content'] ?? '' ?></div>
</article>
<?php if ($related !== []): ?>
<h2>Berita <?= esc($u['label']) ?> lainnya</h2>
<div class="plus-news-list">
<?php foreach ($related as $r): ?><a class="plus-news-item" href="<?= base_url($u['slug'] . '/berita/' . esc($r['slug'])) ?>">
<?= plus_jenjang_badge($r['jenjang'] ?? $u['slug']) ?><strong><?= esc($r['title']) ?></strong>
<span><?= esc(date('j M Y', strtotime($r['published_at'] ?? $r['created_at'] ?? 'now'))) ?></span></a><?php endforeach; ?>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
