<?php

use App\Libraries\Plus;
use App\Models\SettingModel;

if (!function_exists('plus_settings')) {
    function plus_settings(): array
    {
        return Plus::settings();
    }
}

if (!function_exists('plus_site')) {
    /** Identitas situs untuk halaman publik Plus. */
    function plus_site(): array
    {
        $m = new SettingModel();
        $s = $m->getMany([
            'site_name', 'site_tagline', 'site_description', 'contact_phone',
            'contact_email', 'contact_address', 'footer_copyright', 'spmb_url',
        ]);
        return [
            'site_name' => $s['site_name'] ?? 'MTs Sabilul Muttaqin',
            'site_tagline' => $s['site_tagline'] ?? '',
            'site_description' => $s['site_description'] ?? '',
            'contact_phone' => $s['contact_phone'] ?? '',
            'contact_email' => $s['contact_email'] ?? '',
            'contact_address' => $s['contact_address'] ?? '',
            'footer_copyright' => $s['footer_copyright'] ?? '',
            'spmb_url' => $s['spmb_url'] ?? '#',
        ];
    }
}

if (!function_exists('plus_wa_float')) {
    /** URL satu pintu CBT & E-Learning (kosong = tombol sembunyi). */
    function plus_cbt_elearning_url(): string
    {
        try {
            return trim((string) (Plus::settings()['plus_cbt_elearning_url'] ?? ''));
        } catch (Throwable) {
            return '';
        }
    }
}

if (!function_exists('plus_filter_service_links')) {
    /**
     * Buang entri lama berlabel CBT / E-Learning dari daftar tautan layanan
     * (mis. footer_links bawaan tema) agar tidak tampil dobel; pintu tunggal
     * "CBT & E-Learning" ditambahkan terpisah dari pengaturan Plus.
     */
    function plus_filter_service_links(array $links): array
    {
        return array_values(array_filter($links, static function ($item) {
            $label = strtolower(trim((string) ($item['label'] ?? $item['title'] ?? '')));
            return !in_array($label, ['cbt', 'e-learning', 'elearning', 'cbt & e-learning'], true);
        }));
    }
}

if (!function_exists('plus_wa_float')) {
    /** Tombol WhatsApp melayang + pintu CBT & E-Learning (bila URL diisi). */
    function plus_wa_float(): string
    {
        try {
            $s = Plus::settings();
        } catch (Throwable) {
            return '';
        }
        $html = '';
        $links = [];
        if (!empty($s['plus_cbt_elearning_url'])) {
            $links[] = ['url' => $s['plus_cbt_elearning_url'], 'label' => 'CBT & E-Learning',
                'icon' => '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>'];
        }
        if ($links !== []) {
            $html .= '<div class="plus-quicklinks" aria-label="Pintu layanan">';
            foreach ($links as $l) {
                $html .= '<a class="plus-quicklink" href="' . esc($l['url']) . '" target="_blank" rel="noopener" aria-label="' . esc($l['label'], 'attr') . '">'
                    . '<span class="plus-quicklink-icon" aria-hidden="true">' . $l['icon'] . '</span>'
                    . '<span class="plus-quicklink-label">' . esc($l['label']) . '</span></a>';
            }
            $html .= '</div>';
        }
        if (($s['plus_wa_enabled'] ?? '1') === '1' && trim((string) $s['plus_wa_number']) !== '') {
            $href = Plus::waLink((string) $s['plus_wa_number'], (string) $s['plus_wa_message']);
            $html .= '<a class="plus-wa-float" href="' . esc($href) . '" target="_blank" rel="noopener" aria-label="Chat WhatsApp madrasah">'
                . '<svg viewBox="0 0 32 32" width="30" height="30" fill="#fff" aria-hidden="true"><path d="M16 3C9.4 3 4 8.3 4 14.9c0 2.4.7 4.7 2 6.7L4 29l7.6-2c1.3.7 2.8 1.1 4.4 1.1 6.6 0 12-5.3 12-11.9S22.6 3 16 3zm0 21.7c-1.5 0-2.9-.4-4.2-1.2l-.3-.2-3.1.8.8-3-.2-.3a9.7 9.7 0 0 1-1.5-5.1C7.5 10.2 11.3 6.4 16 6.4s8.5 3.8 8.5 8.5-3.8 9.8-8.5 9.8zm4.7-7.1c-.3-.1-1.5-.8-1.8-.8-.2-.1-.4-.1-.6.1-.2.3-.7.8-.8 1-.2.2-.3.2-.6.1a7.9 7.9 0 0 1-3.9-3.4c-.3-.5.3-.5.8-1.6.1-.2 0-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a13.6 13.6 0 0 0 5.3 4.7c2 .9 2.4.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.4-.3z"/></svg>'
                . '<span>WhatsApp</span></a>';
        }
        return $html;
    }
}

if (!function_exists('plus_asset_url')) {
    /**
     * URL aset Plus dengan versi (cache-busting). Tanpa ini browser/CDN
     * memakai plus.css lama dari cache sesudah update, sehingga kelas baru
     * (kartu/saring jenjang) tampil tanpa gaya. Versi = versi aplikasi +
     * waktu ubah file, jadi setiap update otomatis memuat file terbaru.
     */
    function plus_asset_url(string $path): string
    {
        $file = FCPATH . $path;
        $v = '1.2.0' . (is_file($file) ? '.' . filemtime($file) : '');
        return base_url($path) . '?v=' . $v;
    }
}

if (!function_exists('plus_css_tag')) {
    /**
     * Tag CSS Plus: file berversi + CSS kritis jenjang yang disematkan
     * langsung. Sematan ini menjamin kartu jenjang, bar saring, dan label
     * tetap bergaya benar walau plus.css lama masih tertahan cache atau
     * folder public belum tertimpa saat update.
     */
    function plus_css_tag(): string
    {
        $critical = '<style id="plus-critical">'
            . '.plus-jenjang-badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;vertical-align:middle}'
            . '.plus-jenjang-filter{display:flex;flex-wrap:wrap;gap:8px;margin:18px auto;max-width:1180px;padding:0 16px;box-sizing:border-box}'
            . '.plus-jenjang-tab{display:inline-block;padding:8px 18px;border-radius:999px;border:1px solid #dfe7e0;background:#fff;color:#1c2b26;text-decoration:none;font-weight:700;font-size:14px;line-height:1.4}'
            . '.plus-jenjang-tab.active{background:#146b4a;color:#fff;border-color:#146b4a}'
            . '.plus-unit-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px;margin:22px 0;position:relative;z-index:1;box-sizing:border-box}'
            . '.plus-unit-card{background:#fff;border:1px solid #dfe7e0;border-radius:16px;padding:20px;text-decoration:none;color:#1c2b26;display:grid;gap:7px;align-content:start;box-shadow:0 4px 16px rgba(20,60,45,.06);box-sizing:border-box}'
            . '.plus-unit-card:hover{border-color:#d9a441}'
            . '.plus-unit-card.active{outline:2px solid #146b4a}'
            . '.plus-unit-label{justify-self:start;padding:4px 12px;border-radius:999px;font-weight:800;font-size:13px}'
            . '.plus-unit-card strong{font-size:19px;color:#1c2b26}'
            . '.plus-unit-card>span{color:#5b6b63;font-size:14px;line-height:1.5}'
            . '.plus-unit-more{color:#146b4a;font-weight:800}'
            . '.plus-unit-stats{font-weight:700;color:#17356b}'
            . '.plus-home .plus-unit-cards{margin:22px 0 0}'
            . '.plus-home .plus-search{position:relative;z-index:1;margin:20px auto 0!important}'
            . '@media (max-width:640px){.plus-unit-cards{grid-template-columns:1fr}.plus-jenjang-filter{padding:0 12px}.plus-jenjang-tab{padding:7px 14px;font-size:13px}'
            . '.plus-home .plus-cards{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:10px}'
            . 'body .plus-wa-float{width:50px!important;height:50px!important;padding:0!important;border-radius:50%!important;right:14px!important;bottom:calc(14px + env(safe-area-inset-bottom,0px))!important;justify-content:center}'
            . 'body .plus-wa-float>span{display:none!important}'
            . 'body .plus-quicklinks{left:14px!important;bottom:calc(14px + env(safe-area-inset-bottom,0px))!important}'
            . 'body .plus-quicklink{width:50px!important;height:50px!important;padding:0!important;border-radius:50%!important;justify-content:center}'
            . 'body .plus-quicklink-label{display:none!important}'
            . 'footer,.plus-footer{padding-bottom:calc(84px + env(safe-area-inset-bottom,0px))!important}}'
            . '.plus-unit-header{background:linear-gradient(120deg,#0d4d34,#17356b);color:#fff;padding:12px 0 16px}.plus-unit-top{display:flex;flex-wrap:wrap;gap:10px;justify-content:space-between;align-items:center}.plus-unit-yayasan{color:#e8f3ec;text-decoration:none;font-weight:700;font-size:14px}.plus-unit-switch{display:flex;gap:6px}.plus-unit-switch a{color:#fff;text-decoration:none;font-weight:800;font-size:13px;padding:5px 14px;border:1px solid rgba(255,255,255,.45);border-radius:999px}.plus-unit-switch a.active{background:#d9a441;color:#231a05;border-color:#d9a441}.plus-unit-brand{display:flex;gap:14px;align-items:center;color:#fff;text-decoration:none;margin:14px 0 12px}.plus-unit-brand strong{display:block;font-size:clamp(22px,4vw,32px);line-height:1.15}.plus-unit-brand small{display:block;opacity:.85;font-size:13px;margin-top:2px}.plus-unit-brand-badge{background:#d9a441;color:#231a05;font-weight:900;border-radius:14px;padding:14px 12px;font-size:18px}.plus-unit-nav{display:flex;flex-wrap:wrap;gap:6px 16px}.plus-unit-nav a{color:#e8f3ec;text-decoration:none;font-weight:700;font-size:14px;padding:4px 0}.plus-unit-nav a:hover{color:#d9a441}.plus-unit-hero{background:linear-gradient(130deg,#0d4d34,#17356b);color:#fff;border-radius:20px;padding:34px;margin-bottom:22px}.plus-unit-hero h1{color:#fff;font-size:clamp(28px,5vw,44px);margin:10px 0 8px}.plus-unit-hero p{max-width:680px;line-height:1.6;opacity:.95}.plus-unit-hero-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:18px}.plus-unit-article{max-width:820px}.plus-unit-article-img{max-width:100%;border-radius:16px}.plus-unit-footlinks{display:flex;flex-wrap:wrap;gap:6px 16px;margin:8px 0}.plus-unit-footlinks a{color:#dbe6f5}.plus-news-item .plus-jenjang-badge{justify-self:start}@media (max-width:640px){.plus-unit-hero{padding:22px}.plus-unit-brand-badge{padding:10px 9px;font-size:15px}.plus-unit-nav{gap:4px 12px}.plus-unit-nav a{font-size:13px}}'
            . '</style>';
        return '<link rel="stylesheet" href="' . plus_asset_url('css/plus.css') . '">' . $critical;
    }
}

if (!function_exists('plus_assets')) {
    function plus_assets(): string
    {
        return plus_css_tag()
            . '<script defer src="' . plus_asset_url('js/plus.js') . '"></script>';
    }
}

if (!function_exists('plus_jenjang_badge')) {
    /** Label jenjang berwarna; menerima nilai jenjang atau baris data. */
    function plus_jenjang_badge($value): string
    {
        Plus::ensureInstalled();
        if (is_array($value)) {
            $value = $value['jenjang'] ?? 'yayasan';
        }
        $html = '';
        foreach (explode(',', (string) $value) as $item) {
            $key = Plus::normalizeJenjang($item);
            $meta = Plus::JENJANG[$key];
            $html .= '<span class="plus-jenjang-badge plus-jenjang-' . $key . '" style="color:'
                . $meta['color'] . ';background:' . $meta['bg'] . '">' . esc($meta['label']) . '</span> ';
        }
        return trim($html);
    }
}

if (!function_exists('plus_jenjang_filter')) {
    /** Bar saring jenjang: Semua/Yayasan/MDT/MTs/MA untuk halaman daftar. */
    function plus_jenjang_filter(string $path): string
    {
        Plus::ensureInstalled();
        $current = strtolower(trim((string) ($_GET['jenjang'] ?? '')));
        if (!isset(Plus::JENJANG[$current])) {
            $current = '';
        }
        $params = $_GET;
        unset($params['jenjang'], $params['page']);
        $html = '<nav class="plus-jenjang-filter" aria-label="Saring jenjang">';
        $items = ['' => 'Semua'] + array_map(static fn ($m) => $m['label'], Plus::JENJANG);
        foreach ($items as $key => $label) {
            $q = $params;
            if ($key !== '') {
                $q['jenjang'] = $key;
            }
            $url = base_url($path) . ($q !== [] ? '?' . http_build_query($q) : '');
            $active = $current === $key ? ' active' : '';
            $html .= '<a class="plus-jenjang-tab' . $active . ($key !== '' ? ' plus-jenjang-' . $key : '')
                . '" href="' . esc($url) . '"' . ($active !== '' ? ' aria-current="page"' : '') . '>'
                . esc($label) . '</a>';
        }
        return $html . '</nav>';
    }
}

if (!function_exists('plus_jenjang_select')) {
    /** Pilihan jenjang untuk form publik/admin. $includeYayasan=false untuk PPDB/kelulusan/alumni. */
    function plus_jenjang_select(string $name = 'jenjang', string $selected = '', bool $includeYayasan = true, bool $required = true): string
    {
        $html = '<select name="' . esc($name, 'attr') . '" class="plus-jenjang-select form-select"'
            . ($required ? ' required' : '') . ' aria-label="Pilih jenjang">';
        foreach (Plus::JENJANG as $key => $meta) {
            if (!$includeYayasan && $key === 'yayasan') {
                continue;
            }
            $label = $key === 'yayasan' ? 'Yayasan (umum)' : Plus::UNITS[$key]['name'];
            $html .= '<option value="' . $key . '"' . ($selected === $key ? ' selected' : '') . '>'
                . esc($label) . '</option>';
        }
        return $html . '</select>';
    }
}

if (!function_exists('plus_unit_cards')) {
    /** Tiga kartu besar jenjang MDT/MTs/MA untuk homepage yayasan. */
    function plus_unit_cards(): string
    {
        try {
            $units = Plus::allUnitSettings();
        } catch (Throwable) {
            return '';
        }
        $html = '<div class="plus-unit-cards" aria-label="Jenjang pendidikan">';
        foreach ($units as $slug => $unit) {
            $meta = Plus::JENJANG[$slug];
            $stats = trim((string) $unit['stats_siswa']) !== ''
                ? '<span class="plus-unit-stats">' . esc($unit['stats_siswa']) . ' siswa</span>' : '';
            $html .= '<a class="plus-unit-card plus-jenjang-' . $slug . '" href="' . base_url($slug) . '">'
                . '<span class="plus-unit-label" style="color:' . $meta['color'] . ';background:' . $meta['bg'] . '">'
                . esc($unit['label']) . '</span>'
                . '<strong>' . esc($unit['name']) . '</strong>'
                . '<span>' . esc($unit['desc']) . '</span>' . $stats
                . '<span class="plus-unit-more">Lihat profil ' . esc($unit['label']) . ' →</span></a>';
        }
        return $html . '</div>';
    }
}
