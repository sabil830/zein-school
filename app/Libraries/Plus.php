<?php

namespace App\Libraries;

use App\Models\SettingModel;
use Config\Database;
use DateTimeImmutable;
use DateTimeZone;
use Throwable;

/**
 * Zein School — fitur tambahan di atas CMS Sekolahku v3.2.0 (MIT).
 *
 * Modul: WhatsApp melayang, PTSP Online, jadwal sholat lokal, slider hero,
 * cek kelulusan, pendaftaran alumni, pintu CBT & E-Learning, pencarian hero,
 * kartu info, redirect slug berita lama.
 *
 * Tabel dibuat otomatis (idempoten) saat pertama kali dipakai, jadi tidak
 * ada langkah migrasi manual. File PLUS.sql di root paket berisi DDL yang
 * sama untuk yang lebih suka menjalankan migrasi sendiri.
 */
class Plus
{
    public const VERSION = 'Zein School 1.2.0 Web Utuh per Jenjang — Zein Group (basis CMS Sekolahku v3.2.0, MIT)';

    public const PTSP_SERVICES = [
        'Surat Keterangan Aktif',
        'Legalisir Ijazah/Rapor',
        'Surat Mutasi',
        'Pengaduan & Saran',
        'Permohonan Informasi',
        'Lainnya',
    ];

    public const PTSP_STATUSES = ['Diterima', 'Diproses', 'Selesai', 'Ditolak'];

    /** Jenjang/unit yayasan: kunci => label + warna label (konsisten semua tema). */
    public const JENJANG = [
        'yayasan' => ['label' => 'Yayasan', 'color' => '#b8860b', 'bg' => '#fdf3d7'],
        'mdt'     => ['label' => 'MDT',     'color' => '#1d4ed8', 'bg' => '#dbeafe'],
        'mts'     => ['label' => 'MTs',     'color' => '#15803d', 'bg' => '#dcfce7'],
        'ma'      => ['label' => 'MA',      'color' => '#c2410c', 'bg' => '#ffedd5'],
    ];

    /** Tiga sekolah di bawah yayasan. */
    public const UNITS = [
        'mdt' => ['label' => 'MDT', 'name' => 'MDT Sabilul Muttaqin',
                  'desc' => 'Madrasah Diniyah Takmiliyah setingkat MI, belajar sore hari.'],
        'mts' => ['label' => 'MTs', 'name' => 'MTs Sabilul Muttaqin',
                  'desc' => 'Madrasah Tsanawiyah setingkat SMP.'],
        'ma'  => ['label' => 'MA',  'name' => 'MA Sabilul Muttaqin',
                  'desc' => 'Madrasah Aliyah setingkat SMA.'],
    ];

    /** Normalisasi nilai jenjang; tidak dikenal => yayasan. */
    public static function normalizeJenjang($value): string
    {
        $v = strtolower(trim((string) $value));
        return isset(self::JENJANG[$v]) ? $v : 'yayasan';
    }

    /** Guru bisa mengajar di beberapa jenjang: simpan daftar koma, mis. "mts,ma". */
    public static function normalizeJenjangList($value): string
    {
        $items = is_array($value) ? $value : explode(',', (string) $value);
        $out = [];
        foreach ($items as $item) {
            $v = strtolower(trim((string) $item));
            if (isset(self::JENJANG[$v]) && !in_array($v, $out, true)) {
                $out[] = $v;
            }
        }
        return $out === [] ? 'yayasan' : implode(',', $out);
    }

    /** Pengaturan per jenjang (nama, kepala, visi-misi, statistik, PPDB). */
    public static function unitSettings(string $slug): array
    {
        self::ensureInstalled();
        $slug = isset(self::UNITS[$slug]) ? $slug : 'mts';
        $defaults = [
            'name' => self::UNITS[$slug]['name'],
            'desc' => self::UNITS[$slug]['desc'],
            'head' => '', 'head_role' => 'Kepala Madrasah', 'greeting' => '',
            'visi' => '', 'misi' => '', 'programs' => '',
            'stats_siswa' => '', 'stats_guru' => '', 'stats_prestasi' => '', 'stats_alumni' => '',
            'ppdb_info' => '', 'ppdb_url' => '', 'ppdb_wa' => '',
        ];
        $model = new SettingModel();
        $keys = [];
        foreach (array_keys($defaults) as $k) {
            $keys[] = 'plus_jenjang_' . $slug . '_' . $k;
        }
        $saved = $model->getMany($keys);
        foreach ($defaults as $k => $v) {
            $savedVal = $saved['plus_jenjang_' . $slug . '_' . $k] ?? null;
            if ($savedVal !== null && $savedVal !== '') {
                $defaults[$k] = $savedVal;
            }
        }
        $defaults['slug'] = $slug;
        $defaults['label'] = self::UNITS[$slug]['label'];
        return $defaults;
    }

    /** Sambutan Ketua Yayasan + profil yayasan (diisi admin; kosong = blok sembunyi). */
    public static function yayasanProfile(): array
    {
        self::ensureInstalled();
        $defaults = [
            'chair_name' => '', 'chair_photo' => '', 'chair_greeting' => '',
            'history' => '', 'visi' => '', 'misi' => '', 'structure' => '',
        ];
        $model = new SettingModel();
        $keys = array_map(static fn ($k) => 'plus_yayasan_' . $k, array_keys($defaults));
        $saved = $model->getMany($keys);
        foreach ($defaults as $k => $v) {
            $val = $saved['plus_yayasan_' . $k] ?? null;
            if ($val !== null) {
                $defaults[$k] = $val;
            }
        }
        return $defaults;
    }

    /** @return array<string,array> pengaturan ketiga jenjang */
    public static function allUnitSettings(): array
    {
        $out = [];
        foreach (array_keys(self::UNITS) as $slug) {
            $out[$slug] = self::unitSettings($slug);
        }
        return $out;
    }

    /** Pengaturan bawaan fitur Plus (kunci di tabel settings). */
    public const DEFAULT_SETTINGS = [
        'plus_wa_enabled'   => '1',
        'plus_wa_number'    => '085229664661',
        'plus_wa_message'   => 'Assalamualaikum, saya ingin bertanya tentang Yayasan Sabilul Muttaqin.',
        // CBT & E-Learning adalah SATU aplikasi: satu pintu, satu URL.
        'plus_cbt_elearning_url' => '',
        'plus_prayer_lat'   => '-0.95',
        'plus_prayer_lng'   => '103.30',
        'plus_prayer_tz'    => '7',
        'plus_prayer_city'  => 'Pengabuan, Kab. Tanjung Jabung Barat',
        'plus_spmb_status'  => 'Info PPDB/SPMB: hubungi madrasah',
        'plus_accreditation' => '',
    ];

    private static bool $installed = false;

    public static function db()
    {
        return Database::connect();
    }

    /**
     * Buat tabel Plus + pengaturan bawaan bila belum ada. Idempoten dan
     * aman dipanggil di setiap request (dijaga flag statis + cek setting).
     */
    public static function ensureInstalled(): void
    {
        if (self::$installed) {
            return;
        }
        self::$installed = true;

        try {
            $db = self::db();
            if (!$db->tableExists('plus_ptsp')) {
                foreach (self::ddl() as $sql) {
                    $db->query($sql);
                }
            }
            self::ensureUserFlagColumn($db);
            self::ensureJenjangColumns($db);
            self::seedSettings();
            self::seedIdentityIfSample();
            self::seedYayasanIdentity();
            self::seedJenjangMenu($db);
            self::seedSlidesIfEmpty();
            self::seedGraduationSampleIfEmpty();
            self::cleanupSampleData113($db);
        } catch (Throwable $e) {
            log_message('error', 'Plus ensureInstalled gagal: {msg}', ['msg' => $e->getMessage()]);
        }
    }

    /** @return string[] DDL idempoten (sama dengan PLUS.sql). */
    public static function ddl(): array
    {
        return [
            "CREATE TABLE IF NOT EXISTS `plus_ptsp` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `code` varchar(24) NOT NULL,
                `service` varchar(80) NOT NULL,
                `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan',
                `name` varchar(120) NOT NULL,
                `whatsapp` varchar(25) NOT NULL,
                `message` text NOT NULL,
                `attachment` varchar(255) DEFAULT NULL,
                `status` enum('Diterima','Diproses','Selesai','Ditolak') NOT NULL DEFAULT 'Diterima',
                `admin_note` text DEFAULT NULL,
                `ip_address` varchar(45) DEFAULT NULL,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `code` (`code`),
                KEY `idx_ptsp_status` (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
            "CREATE TABLE IF NOT EXISTS `plus_slides` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `title` varchar(160) NOT NULL DEFAULT '',
                `subtitle` varchar(255) NOT NULL DEFAULT '',
                `button_text` varchar(60) NOT NULL DEFAULT '',
                `button_url` varchar(255) NOT NULL DEFAULT '',
                `image` varchar(255) NOT NULL DEFAULT '',
                `sort_order` int NOT NULL DEFAULT 0,
                `is_active` tinyint(1) NOT NULL DEFAULT 1,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_slides_active` (`is_active`,`sort_order`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
            "CREATE TABLE IF NOT EXISTS `plus_graduations` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `nisn` varchar(20) NOT NULL,
                `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan',
                `name` varchar(120) NOT NULL,
                `birth_date` date DEFAULT NULL,
                `class_name` varchar(60) DEFAULT NULL,
                `grad_year` varchar(10) DEFAULT NULL,
                `status` varchar(30) NOT NULL DEFAULT 'Lulus',
                `note` varchar(255) DEFAULT NULL,
                `is_sample` tinyint(1) NOT NULL DEFAULT 0,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `jenjang_nisn` (`jenjang`,`nisn`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
            "CREATE TABLE IF NOT EXISTS `plus_alumni` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `name` varchar(120) NOT NULL,
                `grad_year` varchar(10) NOT NULL,
                `jenjang` varchar(20) NOT NULL DEFAULT 'yayasan',
                `whatsapp` varchar(25) NOT NULL,
                `occupation` varchar(160) DEFAULT NULL,
                `address` varchar(255) DEFAULT NULL,
                `ip_address` varchar(45) DEFAULT NULL,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
            "CREATE TABLE IF NOT EXISTS `plus_news_redirects` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `old_slug` varchar(255) NOT NULL,
                `news_id` int unsigned NOT NULL,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `old_slug` (`old_slug`),
                KEY `idx_redirect_news` (`news_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
        ];
    }

    /**
     * Migrasi yayasan 3 jenjang (idempoten): tambah kolom `jenjang` ke
     * tabel konten + Plus. Data lama otomatis berlabel 'yayasan' lewat
     * DEFAULT kolom, tidak ada data yang dihapus/diubah isinya.
     */
    private static function ensureJenjangColumns($db): void
    {
        $tables = ['news', 'events', 'achievements', 'galleries', 'teachers',
                   'programs', 'plus_ptsp', 'plus_graduations', 'plus_alumni'];
        foreach ($tables as $table) {
            if (!$db->tableExists($table)) {
                continue;
            }
            $fields = array_map(static fn ($f) => $f->name, $db->getFieldData($table));
            if (!in_array('jenjang', $fields, true)) {
                $len = $table === 'teachers' ? 60 : 20;
                $db->query("ALTER TABLE `{$table}` ADD COLUMN `jenjang` varchar({$len}) NOT NULL DEFAULT 'yayasan'");
                $db->query("ALTER TABLE `{$table}` ADD INDEX `idx_{$table}_jenjang` (`jenjang`)");
            }
        }
        // Data contoh kelulusan lama masuk jenjang MTs.
        if ($db->tableExists('plus_graduations')) {
            $db->table('plus_graduations')->where('is_sample', 1)
                ->where('jenjang', 'yayasan')->update(['jenjang' => 'mts']);
        }
        // Kelulusan: NISN unik per jenjang (bukan global lagi).
        if ($db->tableExists('plus_graduations')) {
            $indexes = [];
            foreach ($db->query('SHOW INDEX FROM `plus_graduations`')->getResultArray() as $row) {
                $indexes[$row['Key_name']][] = $row['Column_name'];
            }
            if (!isset($indexes['jenjang_nisn'])) {
                if (isset($indexes['nisn'])) {
                    $db->query('ALTER TABLE `plus_graduations` DROP INDEX `nisn`');
                }
                $db->query('ALTER TABLE `plus_graduations` ADD UNIQUE KEY `jenjang_nisn` (`jenjang`,`nisn`)');
            }
        }
    }

    /**
     * Identitas situs menjadi yayasan, hanya bila masih persis identitas
     * bawaan versi MTs dan belum pernah dijalankan. Pengaturan lain yang
     * sudah diubah admin tidak disentuh.
     */
    private static function seedYayasanIdentity(): void
    {
        $model = new SettingModel();
        if ($model->get('plus_yayasan_identity') !== null) {
            return;
        }
        $model->setSetting('plus_yayasan_identity', '1');
        if ((string) $model->get('site_name') !== 'MTs Sabilul Muttaqin') {
            return;
        }
        $updates = [
            'site_name' => 'Yayasan Sabilul Muttaqin',
            'site_logo_text' => 'Yayasan Sabilul Muttaqin',
            'site_description' => 'Website resmi Yayasan Sabilul Muttaqin — MDT, MTs, dan MA — Pengabuan, Tanjung Jabung Barat, Jambi.',
            'hero_badge' => 'Yayasan Sabilul Muttaqin · Pengabuan',
            'hero_subtitle' => 'Selamat datang di website resmi Yayasan Sabilul Muttaqin: MDT, MTs, dan MA dalam satu atap di Dusun Simpang Raya, Desa Karya Maju, Kecamatan Pengabuan, Kabupaten Tanjung Jabung Barat.',
            'footer_description' => 'Yayasan Sabilul Muttaqin (MDT · MTs · MA) — Pengabuan, Tanjung Jabung Barat, Jambi.',
            'footer_copyright' => '© ' . date('Y') . ' Yayasan Sabilul Muttaqin — All rights reserved.',
        ];
        foreach ($updates as $key => $value) {
            $model->setSetting($key, $value);
        }
    }

    /** Tambah menu Jenjang (MDT/MTs/MA) + PPDB bila belum ada; menu lama utuh. */
    private static function seedJenjangMenu($db): void
    {
        if (!$db->tableExists('menu_items')) {
            return;
        }
        // 1.2.0: menu jenjang lama (/jenjang/ma) diarahkan ke web utuh
        // jenjang (/ma). Hanya URL persis bawaan yang diubah; menu yang
        // sudah diatur admin sendiri tidak disentuh. Idempoten.
        foreach (array_keys(self::UNITS) as $slug) {
            $db->table('menu_items')->where('url', 'jenjang/' . $slug)
                ->update(['url' => $slug]);
        }
        $exists = $db->table('menu_items')->where('url', 'mdt')->countAllResults() > 0;
        if ($exists) {
            // Perbaikan 1.1.1: menu induk Jenjang lama ber-URL '#' sehingga
            // overlay tema mengarahkannya ke homepage. Arahkan ke /jenjang.
            $db->table('menu_items')->where('title', 'Jenjang')
                ->whereIn('url', ['#', '', '/'])
                ->update(['url' => 'jenjang']);
            return;
        }
        $max = (int) ($db->table('menu_items')->where('parent_id', null)
            ->selectMax('sort_order')->get()->getRowArray()['sort_order'] ?? 0);
        $db->table('menu_items')->insert([
            'parent_id' => null, 'title' => 'Jenjang', 'url' => 'jenjang',
            'target' => '_self', 'sort_order' => $max + 1, 'status' => 1, 'type' => 'custom',
        ]);
        $parentId = (int) $db->insertID();
        $i = 0;
        foreach (self::UNITS as $slug => $unit) {
            $db->table('menu_items')->insert([
                'parent_id' => $parentId, 'title' => $unit['name'], 'url' => $slug,
                'target' => '_self', 'sort_order' => $i++, 'status' => 1, 'type' => 'custom',
            ]);
        }
        $db->table('menu_items')->insert([
            'parent_id' => null, 'title' => 'PPDB', 'url' => 'ppdb',
            'target' => '_self', 'sort_order' => $max + 2, 'status' => 1, 'type' => 'custom',
        ]);
    }

    private static function ensureUserFlagColumn($db): void
    {
        if (!$db->tableExists('users')) {
            return;
        }
        $fields = array_map(static fn ($f) => $f->name, $db->getFieldData('users'));
        if (!in_array('must_change_password', $fields, true)) {
            $db->query("ALTER TABLE `users` ADD COLUMN `must_change_password` tinyint(1) NOT NULL DEFAULT 0");
            // Akun superadmin bawaan paket wajib ganti password saat login pertama.
            $db->query("UPDATE `users` SET `must_change_password` = 1 WHERE `username` = 'administrator'");
        }
    }

    private static function seedSettings(): void
    {
        $model = new SettingModel();
        self::migrateCbtElearningUrl($model);
        foreach (self::DEFAULT_SETTINGS as $key => $value) {
            if ($model->get($key) === null) {
                $model->setSetting($key, $value);
            }
        }
    }

    /**
     * Migrasi pengaturan lama dua pintu (plus_cbt_url / plus_elearning_url)
     * menjadi satu pintu plus_cbt_elearning_url. Idempoten: hanya berjalan
     * bila kunci baru belum ada; URL CBT lama didahulukan, bila kosong
     * memakai URL e-learning lama. Kunci lama dikosongkan sesudahnya agar
     * tombol yang sengaja dikosongkan admin tidak muncul lagi.
     */
    private static function migrateCbtElearningUrl(SettingModel $model): void
    {
        if ($model->get('plus_cbt_elearning_url') !== null) {
            return;
        }
        $legacy = trim((string) $model->get('plus_cbt_url'));
        if ($legacy === '') {
            $legacy = trim((string) $model->get('plus_elearning_url'));
        }
        $model->setSetting('plus_cbt_elearning_url', $legacy);
        foreach (['plus_cbt_url', 'plus_cbt_label', 'plus_elearning_url', 'plus_elearning_label'] as $old) {
            if ($model->get($old) !== null) {
                $model->setSetting($old, '');
            }
        }
    }

    /**
     * Ganti identitas contoh "SMA Nusantara" dengan MTs Sabilul Muttaqin
     * hanya bila situs masih berisi data contoh bawaan paket.
     */
    private static function seedIdentityIfSample(): void
    {
        $model = new SettingModel();
        $name = (string) $model->get('site_name');
        if (!str_contains($name, 'Nusantara')) {
            return;
        }

        $identity = [
            'site_name'        => 'Yayasan Sabilul Muttaqin',
            'site_logo_text'   => 'Yayasan Sabilul Muttaqin',
            'site_tagline'     => "Where Tomorrow's Leaders Come Together",
            'site_description' => 'Website resmi Yayasan Sabilul Muttaqin — MDT, MTs, dan MA — Pengabuan, Tanjung Jabung Barat, Jambi.',
            'contact_phone'    => '085229664661',
            'contact_email'    => 'sabilulmuttaqin59@gmail.com',
            'contact_address'  => 'Jl. Simpang Raya Parit 12, Karya Maju, Pengabuan, Tanjung Jabung Barat, Jambi',
            'social_facebook'  => '',
            'social_instagram' => '',
            'social_youtube'   => '',
            'social_tiktok'    => '',
            'spmb_url'         => '#',
            'hero_badge'       => 'Yayasan Sabilul Muttaqin · Pengabuan',
            'hero_title'       => 'Tumbuh Berilmu, Tegak Berkarakter.',
            'hero_subtitle'    => 'Selamat datang di website resmi Yayasan Sabilul Muttaqin: MDT, MTs, dan MA dalam satu atap di Dusun Simpang Raya, Desa Karya Maju, Kecamatan Pengabuan, Kabupaten Tanjung Jabung Barat.',
            'footer_description' => 'Yayasan Sabilul Muttaqin (MDT · MTs · MA) — Pengabuan, Tanjung Jabung Barat, Jambi.',
            'footer_copyright' => '© ' . date('Y') . ' Yayasan Sabilul Muttaqin — All rights reserved.',
            'active_theme'     => 'sabilul',
            'hero_stats'       => json_encode([
                ['label' => 'Siswa', 'value' => '-', 'icon' => 'user-graduate'],
                ['label' => 'Guru & Tendik', 'value' => '-', 'icon' => 'chalkboard-teacher'],
                ['label' => 'Prestasi', 'value' => '-', 'icon' => 'trophy'],
            ], JSON_UNESCAPED_UNICODE),
            'counter_stats'    => json_encode([
                ['icon' => 'user-graduate', 'number' => '0', 'suffix' => '', 'label' => 'Siswa'],
                ['icon' => 'chalkboard-teacher', 'number' => '0', 'suffix' => '', 'label' => 'Guru & Tendik'],
                ['icon' => 'trophy', 'number' => '0', 'suffix' => '', 'label' => 'Prestasi'],
                ['icon' => 'graduation-cap', 'number' => '0', 'suffix' => '', 'label' => 'Alumni'],
            ], JSON_UNESCAPED_UNICODE),
            'principal'        => json_encode([
                'name' => 'Diisi admin',
                'photo' => '',
                'role' => 'Ketua Yayasan',
                'role_title' => 'Ketua Yayasan',
                'quote' => 'Pendidikan merupakan tiket untuk masa depan.',
                'welcome_message' => "Assalamu'alaikum warahmatullahi wabarakatuh. Selamat datang di website resmi Yayasan Sabilul Muttaqin.",
                'sambutan' => "Assalamu'alaikum warahmatullahi wabarakatuh. Selamat datang di website resmi Yayasan Sabilul Muttaqin.",
                'education' => '',
                'years_of_service' => '',
            ], JSON_UNESCAPED_UNICODE),
            'about'            => json_encode([
                'image' => '',
                'content_title' => 'Mengenal Yayasan Sabilul Muttaqin',
                'content_1' => 'Yayasan Sabilul Muttaqin menaungi MDT, MTs, dan MA, berada di Dusun Simpang Raya, Desa Karya Maju, Kecamatan Pengabuan, Kabupaten Tanjung Jabung Barat, Provinsi Jambi.',
                'content_2' => '',
                'visi' => '',
                'misi' => '',
                'accreditation' => '',
                'accreditation_label' => '',
                'highlights' => [],
            ], JSON_UNESCAPED_UNICODE),
        ];

        foreach ($identity as $key => $value) {
            $model->setSetting($key, $value);
        }
    }

    private static function seedSlidesIfEmpty(): void
    {
        $db = self::db();
        if ((int) $db->table('plus_slides')->countAllResults() > 0) {
            return;
        }
        $slides = [
            ['Selamat Datang di Yayasan Sabilul Muttaqin', 'Pengabuan, Tanjung Jabung Barat, Jambi', 'Lihat Profil', 'profile', 'themes/sabilul/img/hero-madrasah.jpg', 1],
            ['Pelayanan Terpadu Satu Pintu (PTSP)', 'Ajukan surat keterangan, legalisir, mutasi, dan pengaduan secara online', 'Ajukan Layanan', 'ptsp', 'themes/sabilul/img/hero-madrasah.jpg', 2],
            ['PPDB / SPMB', 'Penerimaan peserta didik baru MDT, MTs, dan MA', 'Info PPDB', 'ppdb', 'themes/sabilul/img/hero-madrasah.jpg', 3],
        ];
        foreach ($slides as [$title, $sub, $btn, $url, $img, $sort]) {
            $db->table('plus_slides')->insert([
                'title' => $title, 'subtitle' => $sub, 'button_text' => $btn,
                'button_url' => $url, 'image' => $img, 'sort_order' => $sort, 'is_active' => 1,
            ]);
        }
    }

    private static function seedGraduationSampleIfEmpty(): void
    {
        $db = self::db();
        if ((int) $db->table('plus_graduations')->countAllResults() > 0) {
            return;
        }
        // Data contoh untuk uji — ditandai is_sample=1, wajib diganti admin.
        $db->table('plus_graduations')->insert([
            'nisn' => '0012345678',
            'name' => 'CONTOH SISWA (DATA UJI)',
            'birth_date' => '2011-01-01',
            'class_name' => 'IX-A',
            'grad_year' => date('Y'),
            'status' => 'Lulus',
            'note' => 'Data contoh, ganti dengan data kelulusan asli.',
            'jenjang' => 'mts',
            'is_sample' => 1,
        ]);
    }


    /**
     * Pembersihan sekali jalan 1.1.3 (disetujui pemilik situs): hapus data
     * contoh bawaan paket yang masih persis seed dan perbaiki menu sirkular.
     *
     * Aman: hanya baris yang cocok persis judul/nama seed + penanda contoh
     * (SMA Nusantara, @sekolah.sch.id, URL example, placehold.co) yang
     * dihapus. Berita SPMB dan data yang sudah diubah admin tidak disentuh.
     * Ditandai setting plus_cleanup_1_1_3 agar hanya berjalan sekali;
     * seluruhnya dalam satu transaksi.
     */
    private static function cleanupSampleData113($db): void
    {
        $model = new SettingModel();
        if ($model->get('plus_cleanup_1_1_3') !== null) {
            return;
        }

        $counts = [];
        $db->transBegin();
        try {
            // --- Berita contoh (judul persis + isi menyebut SMA Nusantara).
            // Berita SPMB sengaja TIDAK dihapus: itu pengumuman asli situs.
            $counts['news'] = self::deleteExactRows($db, 'news', [
                ['title' => 'Siswa SMA Nusantara Raih Medali Emas Olimpiade Sains Nasional'],
                ['title' => 'Bakti Sosial Siswa SMA Nusantara ke Panti Asuhan'],
            ], static fn (array $r): bool => str_contains((string) ($r['content'] ?? ''), 'SMA Nusantara')
                || str_contains((string) ($r['excerpt'] ?? ''), 'SMA Nusantara'));

            // --- Guru contoh: nama+peran persis seed, atau email @sekolah.sch.id
            $counts['teachers'] = self::deleteExactRows($db, 'teachers', [
                ['name' => 'Drs. Bambang Sutrisno, M.Pd.', 'role' => 'Kepala Sekolah'],
                ['name' => 'Budi Santoso, S.Si., M.T.', 'role' => 'Guru Sains & Teknologi'],
                ['name' => 'Ani Rahmawati, S.Pd., M.Hum.', 'role' => 'Guru Bahasa & Sastra'],
                ['name' => 'Hendra Pratama, S.Pd.', 'role' => 'Guru Olahraga'],
                ['name' => 'Dewi Lestari, S.Pd., M.Pd.', 'role' => 'Guru Matematika'],
                ['name' => 'Rudi Hermawan, S.Si., M.Kom.', 'role' => 'Guru Informatika'],
            ]);
            $counts['teachers'] += self::deleteRowsContaining($db, 'teachers', '@sekolah.sch.id');

            // --- Prestasi contoh (nama siswa + prestasi + tahun persis seed)
            $counts['achievements'] = self::deleteExactRows($db, 'achievements', [
                ['student_name' => 'Alya Putri', 'achievement' => 'Juara 1 Olimpiade Sains Nasional', 'year' => '2026'],
                ['student_name' => 'Raka Firmansyah', 'achievement' => 'Juara 2 Lomba Debat Bahasa Inggris Provinsi', 'year' => '2026'],
                ['student_name' => 'Sinta Nurhaliza', 'achievement' => 'Medali Emas Olimpiade Matematika', 'year' => '2026'],
                ['student_name' => 'Dimas Aditya', 'achievement' => 'Juara 1 Taekwondo Tingkat Kota', 'year' => '2026'],
                ['student_name' => 'Nindy Ayu', 'achievement' => 'Harapan 1 Lomba Karya Ilmiah Remaja', 'year' => '2025'],
                ['student_name' => 'Bayu Prasetyo', 'achievement' => 'Juara 3 Desain Grafis Tingkat Nasional', 'year' => '2025'],
            ]);

            // --- Testimoni contoh (nama + peran persis seed)
            $counts['testimonials'] = self::deleteExactRows($db, 'testimonials', [
                ['name' => 'Alya Putri', 'role' => 'Siswi Kelas XII MIPA · Medali Emas OSN 2026'],
                ['name' => 'H. Mahmud Efendi', 'role' => 'Orang Tua Siswa Kelas X'],
                ['name' => 'Raka Firmansyah', 'role' => 'Alumni 2024 · Kini di Universitas Indonesia'],
            ]);

            // --- Agenda contoh (judul + tanggal + deskripsi persis seed)
            $counts['events'] = self::deleteExactRows($db, 'events', [
                ['title' => 'Upacara HUT RI ke-81', 'event_date' => '2026-08-15'],
                ['title' => 'Lomba Antar Kelas', 'event_date' => '2026-08-22'],
                ['title' => 'Kegiatan Bakti Sosial', 'event_date' => '2026-09-05'],
                ['title' => 'Pentas Seni Akhir Semester', 'event_date' => '2026-09-12'],
            ], static fn (array $r): bool => in_array(trim((string) ($r['description'] ?? '')), [
                'Seluruh siswa dan guru mengikuti upacara peringatan Hari Kemerdekaan RI.',
                'Perlombaan antar kelas meliputi cerdas cermat, seni, dan olahraga.',
                'Kunjungan dan bakti sosial siswa ke panti asuhan di sekitar sekolah.',
                'Pertunjukan seni dari siswa sebagai puncak kegiatan akhir semester.',
            ], true));

            // --- Download contoh: URL example (drive.../example-..., .../1example...)
            $counts['downloads'] = 0;
            if ($db->tableExists('downloads')) {
                foreach ($db->table('downloads')->get()->getResultArray() as $row) {
                    if (preg_match('#example#i', (string) ($row['url'] ?? ''))) {
                        $db->table('downloads')->where('id', $row['id'])->delete();
                        $counts['downloads']++;
                    }
                }
            }

            // --- Galeri contoh: gambar placehold.co (foto asli dibiarkan)
            $counts['galleries'] = 0;
            if ($db->tableExists('galleries')) {
                foreach ($db->table('galleries')->get()->getResultArray() as $row) {
                    if (str_contains((string) ($row['image'] ?? ''), 'placehold.co')) {
                        $db->table('galleries')->where('id', $row['id'])->delete();
                        $counts['galleries']++;
                    }
                }
            }

            // --- Program & Ekskul generik: hanya yang persis seed (judul+deskripsi)
            $counts['programs'] = self::deleteExactRows($db, 'programs', [
                ['title' => 'Sains & Teknologi', 'description' => 'Laboratorium modern dan pembelajaran berbasis proyek untuk riset dan inovasi.'],
                ['title' => 'Seni & Budaya', 'description' => 'Wadah pengembangan bakat seni melalui musik, tari, teater, dan seni rupa.'],
                ['title' => 'Olahraga', 'description' => 'Fasilitas lengkap dan pembinaan atlet muda di berbagai cabang olahraga.'],
                ['title' => 'Bahasa Asing', 'description' => 'Program bilingual dengan native speaker untuk menghadapi era globalisasi.'],
                ['title' => 'Karakter & Religi', 'description' => 'Pendidikan karakter berbasis nilai agama untuk pribadi berakhlak mulia.'],
                ['title' => 'Digital Literacy', 'description' => 'Pembelajaran coding, desain grafis, dan literasi digital untuk era 4.0.'],
            ]);
            $counts['extracurriculars'] = self::deleteExactRows($db, 'extracurriculars', [
                ['title' => 'Robotik', 'description' => 'Belajar merakit dan memprogram robot untuk kompetisi nasional.'],
                ['title' => 'Paduan Suara', 'description' => 'Mengembangkan bakat vokal dan apresiasi musik.'],
                ['title' => 'Olahraga', 'description' => 'Futsal, basket, voli, taekwondo, dan atletik.'],
                ['title' => 'Seni Rupa', 'description' => 'Melukis, menggambar, desain grafis, dan kriya.'],
                ['title' => 'Jurnalistik', 'description' => 'Menulis, fotografi, dan publikasi majalah sekolah.'],
                ['title' => 'Pramuka', 'description' => 'Pembentukan karakter lewat kegiatan kepramukaan.'],
            ]);

            // --- FAQ contoh: pertanyaan persis seed / jawaban menyebut SMA Nusantara
            $counts['faq'] = self::deleteExactRows($db, 'faq', [
                ['question' => 'Bagaimana cara mendaftar di SMA Nusantara?'],
                ['question' => 'Apa saja program unggulan yang tersedia?'],
                ['question' => 'Apakah SMA Nusantara menyediakan beasiswa?'],
                ['question' => 'Bagaimana sistem pembelajaran di SMA Nusantara?'],
                ['question' => 'Bagaimana cara menghubungi SMA Nusantara?'],
            ], static fn (array $r): bool => str_contains((string) ($r['question'] ?? ''), 'SMA Nusantara')
                || str_contains((string) ($r['answer'] ?? ''), 'SMA Nusantara')
                || str_contains((string) ($r['answer'] ?? ''), 'smanusantara'));

            // --- Media sosial contoh: kosongkan URL yang menunjuk akun contoh
            $counts['social_cleared'] = 0;
            foreach (['social_facebook', 'social_instagram', 'social_youtube', 'social_tiktok'] as $key) {
                $val = (string) $model->get($key);
                if ($val !== '' && preg_match('#sekolahku|smanusantara|sma\.nusantara#i', $val)) {
                    $model->setSetting($key, '');
                    $counts['social_cleared']++;
                }
            }

            // --- Sisa teks contoh di pengaturan: ganti penanda SMA Nusantara
            // dengan identitas yayasan (hanya nilai yang mengandung penanda).
            $counts['settings_cleaned'] = 0;
            foreach ($db->table('settings')->get()->getResultArray() as $row) {
                $key = (string) $row['key'];
                $val = (string) ($row['value'] ?? '');
                if (str_starts_with($key, 'plus_') || $val === '') {
                    continue;
                }
                $new = str_replace(
                    ['info@smanusantara.sch.id', 'SMA Nusantara', 'smanusantara.sch.id',
                     '(021) 8790-4521', 'Jl. Cendekia No. 45, Cakung, Jakarta Timur 13910',
                     'Jl. Cendekia No. 45, Cakung'],
                    ['sabilulmuttaqin59@gmail.com', 'Yayasan Sabilul Muttaqin', '',
                     '085229664661',
                     'Jl. Simpang Raya Parit 12, Karya Maju, Pengabuan, Tanjung Jabung Barat, Jambi',
                     'Pengabuan, Tanjung Jabung Barat'],
                    $val
                );
                $new = str_replace(
                    ['Ditulis tim jurnalistik siswa, dikurasi kesiswaan — terbit setiap Senin dan Kamis',
                     'Profil Yayasan Sabilul Muttaqin — SMA unggulan terakreditasi A di Jakarta Timur',
                     'Mengenal lebih dekat sejarah, visi-misi, dan budaya Yayasan Sabilul Muttaqin',
                     'Peminatan MIPA, IPS, dan Bahasa dengan pendampingan olimpiade dan UTBK',
                     '12 kegiatan siswa — dari robotik dan paskibra hingga teater dan jurnalistik',
                     '86 guru dan tendik — 100% sarjana, 61% bergelar magister',
                     '120+ medali dan piala — dari OSN dan robotik hingga tahfidz dan pencak silat',
                     'Apa kata siswa, alumni, dan orang tua tentang Yayasan Sabilul Muttaqin?',
                     'Kabar kampus, prestasi, dan pengumuman Yayasan Sabilul Muttaqin',
                     'Kalender resmi — UTS, open house, Cakrawala Cup, dan pentas seni',
                     'Suasana kampus, laboratorium, dan panggung prestasi',
                     'Liputan lengkap kegiatan dan prestasi warga Yayasan Sabilul Muttaqin',
                     'MIPA Unggulan', 'IPS & Kewirausahaan', 'Bimbingan UTBK', 'Beasiswa Prestasi'],
                    ['Berita dan pengumuman resmi yayasan',
                     'Profil Yayasan Sabilul Muttaqin',
                     'Mengenal lebih dekat sejarah dan visi-misi yayasan',
                     'Program unggulan MDT, MTs, dan MA',
                     'Kegiatan siswa MDT, MTs, dan MA',
                     'Guru dan tenaga kependidikan yayasan',
                     'Prestasi siswa MDT, MTs, dan MA',
                     'Apa kata siswa, alumni, dan orang tua?',
                     'Kabar, prestasi, dan pengumuman yayasan',
                     'Kalender kegiatan yayasan',
                     'Suasana kegiatan MDT, MTs, dan MA',
                     'Liputan lengkap kegiatan dan prestasi yayasan',
                     'MDT Sabilul Muttaqin', 'MTs Sabilul Muttaqin', 'PPDB / SPMB', 'PTSP Online'],
                    $new
                );
                if ($new !== $val) {
                    $model->setSetting($key, $new);
                    $counts['settings_cleaned']++;
                }
            }

            // Pengaturan yang masih persis teks contoh bawaan -> teks yayasan.
            $exactSettings = [
                'footer_description' => ['SMA Nusantara — sekolah menengah atas unggulan di Cakung, Jakarta Timur. Berdiri sejak 1987 di bawah Yayasan Cendekia Nusantara.',
                    'Yayasan Sabilul Muttaqin (MDT · MTs · MA) — Pengabuan, Tanjung Jabung Barat, Jambi.'],
                'site_description' => ['SMA Nusantara adalah sekolah menengah atas unggulan di Jakarta Timur yang memadukan pengajaran disiplin, pembinaan karakter, dan budaya prestasi sejak 1987.',
                    'Website resmi Yayasan Sabilul Muttaqin — MDT, MTs, dan MA — Pengabuan, Tanjung Jabung Barat, Jambi.'],
                'meta_description' => ['SMA Nusantara adalah SMA unggulan terakreditasi A di Jakarta Timur. Kurikulum Merdeka dengan peminatan MIPA, IPS, dan Bahasa, 96% lulusan diterima PTN.',
                    'Website resmi Yayasan Sabilul Muttaqin — MDT, MTs, dan MA — Pengabuan, Tanjung Jabung Barat, Jambi.'],
                'meta_keywords' => ['sma nusantara, sekolah jakarta timur, kurikulum merdeka, sekolah unggulan, SPMB, akreditasi A',
                    'yayasan sabilul muttaqin, mdt, mts, ma, pengabuan, tanjung jabung barat, ppdb'],
                'site_tagline' => ['Unggul dalam Prestasi, Luhur dalam Budi Pekerti',
                    "Where Tomorrow's Leaders Come Together"],
                'contact_email' => ['info@smanusantara.sch.id', 'sabilulmuttaqin59@gmail.com'],
                'contact_phone' => ['(021) 8790-4521', '085229664661'],
                'hero_subtitle' => ['Sejak 1987, SMA Nusantara mendampingi 1.240 siswa bertumbuh lewat pengajaran yang disiplin, pembinaan karakter yang konsisten, dan budaya prestasi yang hidup setiap hari.',
                    'Selamat datang di website resmi Yayasan Sabilul Muttaqin: MDT, MTs, dan MA dalam satu atap di Dusun Simpang Raya, Desa Karya Maju, Kecamatan Pengabuan, Kabupaten Tanjung Jabung Barat.'],
            ];
            foreach ($exactSettings as $key => [$sample, $replacement]) {
                if ((string) $model->get($key) === $sample) {
                    $model->setSetting($key, $replacement);
                    $counts['settings_cleaned']++;
                }
            }

            // Sambutan/profil contoh persis bawaan -> generik yayasan.
            $principal = (string) $model->get('principal');
            if (str_contains($principal, 'Bambang Sutrisno')) {
                $model->setSetting('principal', json_encode([
                    'name' => 'Diisi admin', 'photo' => '', 'role' => 'Ketua Yayasan',
                    'role_title' => 'Ketua Yayasan',
                    'quote' => 'Pendidikan merupakan tiket untuk masa depan.',
                    'welcome_message' => "Assalamu'alaikum warahmatullahi wabarakatuh. Selamat datang di website resmi Yayasan Sabilul Muttaqin.",
                    'sambutan' => "Assalamu'alaikum warahmatullahi wabarakatuh. Selamat datang di website resmi Yayasan Sabilul Muttaqin.",
                    'education' => '', 'years_of_service' => '',
                ], JSON_UNESCAPED_UNICODE));
                $counts['settings_cleaned']++;
            }
            $about = (string) $model->get('about');
            if (str_contains($about, 'Cendekia Nusantara')) {
                $model->setSetting('about', json_encode([
                    'image' => '', 'content_title' => 'Mengenal Yayasan Sabilul Muttaqin',
                    'content_1' => 'Yayasan Sabilul Muttaqin menaungi MDT, MTs, dan MA, berada di Dusun Simpang Raya, Desa Karya Maju, Kecamatan Pengabuan, Kabupaten Tanjung Jabung Barat, Provinsi Jambi.',
                    'content_2' => '', 'visi' => '', 'misi' => '',
                    'accreditation' => '', 'accreditation_label' => '', 'highlights' => [],
                ], JSON_UNESCAPED_UNICODE));
                $counts['settings_cleaned']++;
            }

            // --- Email admin contoh -> email yayasan (hanya bila masih persis contoh)
            $counts['admin_email'] = 0;
            if ($db->tableExists('users')) {
                $counts['admin_email'] = $db->table('users')
                    ->where('email', 'admin@smanusantara.sch.id')
                    ->update(['email' => 'sabilulmuttaqin59@gmail.com']) ? $db->affectedRows() : 0;
            }

            // --- Menu sirkular / yatim: putuskan siklus, nonaktifkan titik putusnya
            $counts['menus_fixed'] = self::repairCircularMenus($db);

            $model->setSetting('plus_cleanup_1_1_3', json_encode([
                'at' => date('Y-m-d H:i:s'),
                'deleted' => $counts,
            ], JSON_UNESCAPED_UNICODE));

            if ($db->transStatus() === false) {
                $db->transRollback();
                return;
            }
            $db->transCommit();
            log_message('info', 'Plus cleanup 1.1.3 selesai: {counts}', ['counts' => json_encode($counts)]);
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Plus cleanup 1.1.3 gagal (dibatalkan): {msg}', ['msg' => $e->getMessage()]);
        }
    }

    /**
     * Hapus baris yang cocok persis semua pasangan kolom=>nilai pada salah
     * satu spec, dan (bila diberikan) lolos pemeriksaan tambahan $guard.
     *
     * @param array<int,array<string,string>> $specs
     */
    private static function deleteExactRows($db, string $table, array $specs, ?callable $guard = null): int
    {
        if (!$db->tableExists($table)) {
            return 0;
        }
        $fields = array_map(static fn ($f) => $f->name, $db->getFieldData($table));
        $deleted = 0;
        foreach ($db->table($table)->get()->getResultArray() as $row) {
            foreach ($specs as $spec) {
                $match = true;
                foreach ($spec as $col => $val) {
                    if (!in_array($col, $fields, true)
                        || trim((string) ($row[$col] ?? '')) !== $val) {
                        $match = false;
                        break;
                    }
                }
                if ($match && ($guard === null || $guard($row))) {
                    $db->table($table)->where('id', $row['id'])->delete();
                    $deleted++;
                    break;
                }
            }
        }
        return $deleted;
    }

    /** Hapus baris yang salah satu kolom teksnya mengandung penanda contoh. */
    private static function deleteRowsContaining($db, string $table, string $needle): int
    {
        if (!$db->tableExists($table)) {
            return 0;
        }
        $deleted = 0;
        foreach ($db->table($table)->get()->getResultArray() as $row) {
            foreach ($row as $val) {
                if (is_string($val) && str_contains($val, $needle)) {
                    $db->table($table)->where('id', $row['id'])->delete();
                    $deleted++;
                    break;
                }
            }
        }
        return $deleted;
    }

    /**
     * Perbaiki menu yang tidak terjangkau dari root: siklus parent
     * (A->B->A) dan parent yang sudah tidak ada. Siklus diputus pada id
     * terkecil di dalam siklus dan item itu dinonaktifkan (status=0,
     * tidak tampil publik, tetap terlihat & bisa diaktifkan lagi di
     * admin); anak-anaknya tetap menempel padanya. Menu aktif yang sehat
     * (Beranda/Profil/Program/Berita/Kontak/Lainnya/Jenjang/PPDB dan
     * anak-anaknya) tidak diubah.
     *
     * @return int jumlah item yang diperbaiki
     */
    private static function repairCircularMenus($db): int
    {
        if (!$db->tableExists('menu_items')) {
            return 0;
        }
        $items = $db->table('menu_items')->get()->getResultArray();
        $parent = [];
        foreach ($items as $item) {
            $pid = $item['parent_id'];
            $parent[(int) $item['id']] = ($pid === null || $pid === '' || (int) $pid === 0)
                ? null : (int) $pid;
        }

        $fixed = 0;
        // Parent menunjuk id yang tidak ada -> jadikan root nonaktif.
        foreach ($parent as $id => $pid) {
            if ($pid !== null && !array_key_exists($pid, $parent)) {
                $db->table('menu_items')->where('id', $id)
                    ->update(['parent_id' => null, 'status' => 0]);
                $parent[$id] = null;
                $fixed++;
            }
        }
        // Siklus: telusuri rantai parent tiap item; putus di id terkecil siklus.
        foreach (array_keys($parent) as $start) {
            $seen = [];
            $cur = $start;
            while ($cur !== null) {
                if (isset($seen[$cur])) {
                    // $cur adalah awal siklus; kumpulkan anggota siklusnya.
                    $cycle = [];
                    $c = $cur;
                    do {
                        $cycle[] = $c;
                        $c = $parent[$c];
                    } while ($c !== null && $c !== $cur);
                    $breakId = min($cycle);
                    $db->table('menu_items')->where('id', $breakId)
                        ->update(['parent_id' => null, 'status' => 0]);
                    $parent[$breakId] = null;
                    $fixed++;
                    break;
                }
                $seen[$cur] = true;
                $cur = $parent[$cur] ?? null;
            }
        }
        return $fixed;
    }

    /** Ambil semua pengaturan Plus (dengan bawaan). */
    public static function settings(): array
    {
        self::ensureInstalled();
        $model = new SettingModel();
        $out = self::DEFAULT_SETTINGS;
        foreach ($model->getMany(array_keys(self::DEFAULT_SETTINGS)) as $k => $v) {
            if ($v !== null) {
                $out[$k] = $v;
            }
        }
        return $out;
    }

    /** Normalisasi nomor WA Indonesia ke format internasional 62... */
    public static function waNumber(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        return $digits;
    }

    public static function waLink(string $number, string $message = ''): string
    {
        $num = self::waNumber($number);
        if ($num === '') {
            return '#';
        }
        $url = 'https://wa.me/' . $num;
        if (trim($message) !== '') {
            $url .= '?text=' . rawurlencode($message);
        }
        return $url;
    }

    /** Kode registrasi PTSP unik, mis. PTSP-20261214-AB12CD. */
    public static function ptspCode(): string
    {
        $db = self::db();
        do {
            $code = 'PTSP-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $exists = $db->table('plus_ptsp')->where('code', $code)->countAllResults() > 0;
        } while ($exists);
        return $code;
    }

    // ------------------------------------------------------------------
    // Jadwal sholat — perhitungan lokal (algoritma PrayTimes), metode
    // Kemenag RI: sudut Subuh 20°, Isya 18°, Ashar mazhab Syafi'i,
    // ihtiyath +2 menit. Tanpa API luar.
    // ------------------------------------------------------------------

    /**
     * @return array<string,string> nama => HH:MM (Imsak..Isya)
     */
    public static function prayerTimes(?DateTimeImmutable $date = null, ?float $lat = null, ?float $lng = null, ?float $tz = null): array
    {
        $s = self::settings();
        $lat ??= (float) $s['plus_prayer_lat'];
        $lng ??= (float) $s['plus_prayer_lng'];
        $tz ??= (float) $s['plus_prayer_tz'];
        $date ??= new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));

        $y = (int) $date->format('Y');
        $m = (int) $date->format('n');
        $d = (int) $date->format('j');

        // Julian day (tengah hari)
        if ($m <= 2) {
            $y--;
            $m += 12;
        }
        $a = intdiv($y, 100);
        $b = 2 - $a + intdiv($a, 4);
        $jd = (int) (365.25 * ($y + 4716)) + (int) (30.6001 * ($m + 1)) + $d + $b - 1524.5;
        $jd -= $lng / (15 * 24);

        $sun = static function (float $jd): array {
            $D = $jd - 2451545.0;
            $g = self::fixAngle(357.529 + 0.98560028 * $D);
            $q = self::fixAngle(280.459 + 0.98564736 * $D);
            $L = self::fixAngle($q + 1.915 * sin(deg2rad($g)) + 0.020 * sin(deg2rad(2 * $g)));
            $e = 23.439 - 0.00000036 * $D;
            $ra = rad2deg(atan2(cos(deg2rad($e)) * sin(deg2rad($L)), cos(deg2rad($L)))) / 15;
            $ra = self::fixHour($ra);
            $decl = rad2deg(asin(sin(deg2rad($e)) * sin(deg2rad($L))));
            $eqt = $q / 15 - $ra;
            return [$decl, $eqt];
        };

        [$decl, $eqt] = $sun($jd);
        $dhuhr = self::fixHour(12 - $eqt);

        $hourAngle = static function (float $angle) use ($lat, $decl): float {
            $cosH = (-sin(deg2rad($angle)) - sin(deg2rad($decl)) * sin(deg2rad($lat)))
                / (cos(deg2rad($decl)) * cos(deg2rad($lat)));
            $cosH = max(-1.0, min(1.0, $cosH));
            return rad2deg(acos($cosH)) / 15;
        };

        $asrAngle = -rad2deg(atan(1 / (1 + tan(deg2rad(abs($lat - $decl)))))); // Syafi'i factor 1

        $times = [
            'Subuh'   => $dhuhr - $hourAngle(20.0),
            'Terbit'  => $dhuhr - $hourAngle(0.833),
            'Dzuhur'  => $dhuhr,
            'Ashar'   => $dhuhr + $hourAngle($asrAngle),
            'Maghrib' => $dhuhr + $hourAngle(0.833),
            'Isya'    => $dhuhr + $hourAngle(18.0),
        ];

        // Koreksi zona waktu + bujur, lalu ihtiyath Kemenag +2 menit
        // (Terbit tidak ditambah ihtiyath).
        $adjust = $tz - $lng / 15;
        foreach ($times as $k => $v) {
            $times[$k] = self::fixHour($v + $adjust + ($k === 'Terbit' ? 0 : 2 / 60));
        }

        $imsak = self::fixHour($times['Subuh'] - 10 / 60);
        $dhuha = self::fixHour($times['Terbit'] + 20 / 60);

        $fmt = static function (float $t): string {
            $t = self::fixHour($t + 0.5 / 60); // bulatkan ke menit terdekat
            $h = (int) floor($t);
            $min = (int) floor(($t - $h) * 60);
            return sprintf('%02d:%02d', $h, $min);
        };

        return [
            'Imsak'   => $fmt($imsak),
            'Subuh'   => $fmt($times['Subuh']),
            'Terbit'  => $fmt($times['Terbit']),
            'Dhuha'   => $fmt($dhuha),
            'Dzuhur'  => $fmt($times['Dzuhur']),
            'Ashar'   => $fmt($times['Ashar']),
            'Maghrib' => $fmt($times['Maghrib']),
            'Isya'    => $fmt($times['Isya']),
        ];
    }

    private static function fixAngle(float $a): float
    {
        $a = fmod($a, 360.0);
        return $a < 0 ? $a + 360.0 : $a;
    }

    private static function fixHour(float $a): float
    {
        $a = fmod($a, 24.0);
        return $a < 0 ? $a + 24.0 : $a;
    }

    /**
     * Waktu sholat berikutnya dari sekarang.
     * @return array{name:string,time:string,tomorrow:bool}
     */
    public static function nextPrayer(?DateTimeImmutable $now = null): array
    {
        $now ??= new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
        $times = self::prayerTimes($now);
        $current = $now->format('H:i');
        foreach (['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'] as $name) {
            if ($times[$name] > $current) {
                return ['name' => $name, 'time' => $times[$name], 'tomorrow' => false];
            }
        }
        $tomorrow = self::prayerTimes($now->modify('+1 day'));
        return ['name' => 'Subuh', 'time' => $tomorrow['Subuh'], 'tomorrow' => true];
    }
}
