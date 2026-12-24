<?php
// Widget Plus di homepage: slider hero, pencarian besar, kartu info.
// Bekerja di semua tema (Nusantara/Cakrawala/Lentera/Sabilul).
use App\Libraries\Plus as PlusLib;
use App\Models\EventModel;

PlusLib::ensureInstalled();
$__plus = PlusLib::settings();
$__slides = PlusLib::db()->table('plus_slides')->where('is_active', 1)
    ->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
$__next = PlusLib::nextPrayer();
$__today = PlusLib::prayerTimes();
$__events = [];
try { $__events = new EventModel()->getUpcoming(1); } catch (Throwable) {}
$__event = $__events[0] ?? null;
$__yayasan = PlusLib::yayasanProfile();
?>
<?= plus_css_tag() ?>
<section class="plus-home" aria-label="Layanan madrasah">
  <?php if ($__slides !== []): ?>
  <div class="plus-slider" data-plus-slider>
    <?php foreach ($__slides as $i => $slide): ?>
    <?php $img = preg_match('#^https?://#', $slide['image']) ? $slide['image'] : base_url(ltrim($slide['image'], '/')); ?>
    <div class="plus-slide <?= $i === 0 ? 'active' : '' ?>" style="background-image:url('<?= esc($img) ?>')">
      <div class="plus-slide-inner">
        <?php if ($slide['title'] !== ''): ?><h2><?= esc($slide['title']) ?></h2><?php endif; ?>
        <?php if ($slide['subtitle'] !== ''): ?><p><?= esc($slide['subtitle']) ?></p><?php endif; ?>
        <?php if ($slide['button_text'] !== '' && $slide['button_url'] !== ''): ?>
        <a class="plus-btn plus-btn-gold" href="<?= esc(theme_nav_url($slide['button_url'])) ?>"><?= esc($slide['button_text']) ?></a>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if (count($__slides) > 1): ?>
    <div class="plus-dots">
      <?php foreach ($__slides as $i => $slide): ?><button type="button" data-plus-dot="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Slide <?= $i + 1 ?>"></button><?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <?= plus_unit_cards() ?>

  <form class="plus-search" method="get" action="<?= base_url('news/search') ?>" role="search">
    <input type="search" name="search" placeholder="Apa yang ingin Anda cari? Berita, pengumuman, agenda..." aria-label="Cari di website">
    <button type="submit">Cari</button>
  </form>

  <div class="plus-cards">
    <a class="plus-info-card" href="<?= base_url('ptsp') ?>">
      <span class="plus-info-label">PTSP Online</span>
      <strong>Ajukan Layanan</strong>
      <span>Surat keterangan, legalisir, mutasi, pengaduan</span>
    </a>
    <a class="plus-info-card" href="<?= base_url('jadwal-sholat') ?>">
      <span class="plus-info-label">Jadwal Sholat</span>
      <strong><?= esc($__next['name']) ?> <?= esc($__next['time']) ?> WIB<?= $__next['tomorrow'] ? ' (besok)' : '' ?></strong>
      <span>Maghrib <?= esc($__today['Maghrib']) ?> · <?= esc($__plus['plus_prayer_city']) ?></span>
    </a>
    <a class="plus-info-card" href="<?= base_url('agenda') ?>">
      <span class="plus-info-label">Agenda Terdekat</span>
      <strong><?= $__event ? esc($event_title = ($__event['title'] ?? 'Lihat agenda')) : 'Lihat Agenda' ?></strong>
      <span><?= $__event ? esc($__event['start_date'] ?? $__event['date'] ?? '') : 'Kalender kegiatan madrasah' ?></span>
    </a>
    <a class="plus-info-card" href="<?= base_url('ppdb') ?>">
      <span class="plus-info-label">PPDB / SPMB</span>
      <strong><?= esc($__plus['plus_spmb_status']) ?></strong>
      <span><?= $__plus['plus_accreditation'] !== '' ? 'Akreditasi ' . esc($__plus['plus_accreditation']) . ' · ' : '' ?>MDT · MTs · MA — lihat info PPDB</span>
    </a>
  </div>

  <?php if (trim($__yayasan['chair_name']) !== '' || trim($__yayasan['chair_greeting']) !== ''): ?>
  <section class="plus-chair-home" aria-label="Sambutan Ketua Yayasan">
    <?php if (trim($__yayasan['chair_photo']) !== ''): $__photo = preg_match('#^https?://#', $__yayasan['chair_photo']) ? $__yayasan['chair_photo'] : base_url(ltrim($__yayasan['chair_photo'], '/')); ?>
    <img class="plus-chair-photo" src="<?= esc($__photo) ?>" alt="Ketua Yayasan">
    <?php endif; ?>
    <div>
      <span class="plus-info-label">Sambutan Ketua Yayasan</span>
      <?php if (trim($__yayasan['chair_name']) !== ''): ?><h3><?= esc($__yayasan['chair_name']) ?></h3><p class="plus-chair-role">Ketua Yayasan</p><?php endif; ?>
      <?php if (trim($__yayasan['chair_greeting']) !== ''): ?>
      <p><?= esc(mb_strimwidth(trim($__yayasan['chair_greeting']), 0, 420, '…')) ?></p>
      <?php if (mb_strlen(trim($__yayasan['chair_greeting'])) > 420): ?>
      <a class="plus-btn" href="<?= base_url('profil-yayasan') ?>">Selengkapnya</a>
      <?php endif; endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <div class="plus-service-links">
    <a href="<?= base_url('cek-kelulusan') ?>">Cek Kelulusan</a>
    <a href="<?= base_url('pendaftaran-alumni') ?>">Pendaftaran Alumni</a>
    <?php if (!empty($__plus['plus_cbt_elearning_url'])): ?><a href="<?= esc($__plus['plus_cbt_elearning_url']) ?>" target="_blank" rel="noopener">CBT &amp; E-Learning</a><?php endif; ?>
  </div>
</section>
<script defer src="<?= base_url('js/plus.js') ?>"></script>
