<?= $this->extend('plus/layout') ?>
<?= $this->section('content') ?>
<h1>Jenjang Pendidikan</h1>
<p class="plus-lead">Tiga jenjang dalam satu yayasan: MDT, MTs, dan MA Sabilul Muttaqin.
Pilih jenjang untuk masuk ke website utuh jenjang tersebut: profil, berita, guru, agenda, prestasi, galeri, dan PPDB-nya.</p>

<?= plus_unit_cards() ?>

<p>
<a class="plus-btn" href="<?= base_url('ppdb') ?>">PPDB / SPMB</a>
<a class="plus-btn plus-btn-gold" href="<?= base_url('profil-yayasan') ?>">Profil Yayasan</a>
</p>
<?= $this->endSection() ?>
