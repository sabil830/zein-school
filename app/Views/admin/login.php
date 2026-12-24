<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Panel Admin <?= esc($settings['site_name'] ?? 'Sekolah') ?></title>
    <meta name="description" content="Halaman masuk panel administrator <?= esc($settings['site_name'] ?? '') ?>">
                <link href="<?= base_url('css/fontawesome.min.css') ?>" rel="stylesheet">
    <style>
        :root {
            --paper: #faf9f6;
            --card: #ffffff;
            --ink: #1c2430;
            --ink-soft: #4a5568;
            --muted: #8a94a3;
            --line: #e3e1da;
            --navy: #16305b;
            --navy-deep: #0e2347;
            --red: #b3261e;
            --red-wash: #fdf1f0;
            --radius: 8px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background: var(--paper);
            color: var(--ink);
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            grid-template-columns: minmax(340px, 5fr) 6fr;
            grid-template-rows: minmax(0, 1fr);
            -webkit-font-smoothing: antialiased;
        }
        /* ============ Panel identitas ============ */
        .brand-panel {
            background: var(--navy-deep);
            color: #eef1f6;
            padding: 56px 54px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        .brand-panel::after {
            content: '';
            position: absolute;
            inset: 14px;
            border: 1px solid rgba(255,255,255,.16);
            pointer-events: none;
        }
        .brand-kicker {
            font-size: 11px;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: #9fb2cc;
            margin-bottom: 28px;
        }
        .brand-name {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: clamp(30px, 3.4vw, 42px);
            line-height: 1.08;
            letter-spacing: -.01em;
            margin-bottom: 14px;
        }
        .brand-tagline {
            font-size: 14.5px;
            line-height: 1.7;
            color: #c3cede;
            max-width: 52ch;
        }
        .brand-facts {
            list-style: none;
            margin-top: 36px;
            padding-top: 0;
        }
        .brand-facts li {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 16px;
            padding: 13px 2px;
            border-top: 1px solid rgba(255,255,255,.16);
            font-size: 13px;
        }
        .brand-facts li:last-child { border-bottom: 1px solid rgba(255,255,255,.16); }
        .brand-facts .k {
            font-size: 10.5px;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #9fb2cc;
        }
        .brand-facts .v { color: #fff; font-weight: 500; text-align: right; }
        .brand-foot {
            margin-top: 30px;
            font-size: 11.5px;
            letter-spacing: .08em;
            color: #8fa3bf;
        }
        .brand-contact {
            margin-top: 26px;
        }
        .brand-contact .k {
            font-size: 10.5px;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #9fb2cc;
            margin-bottom: 12px;
        }
        .brand-contact ul { list-style: none; }
        .brand-contact li {
            font-size: 13px;
            line-height: 1.5;
            color: #dbe3ef;
            margin-bottom: 9px;
        }
        .brand-contact li:last-child { margin-bottom: 0; }
        .brand-contact a { color: #fff; text-decoration: none; }
        .brand-contact a:hover { text-decoration: underline; }
        .brand-social {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }
        .brand-social a {
            width: 34px;
            height: 34px;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #eef1f6;
            font-size: 13px;
            text-decoration: none;
            transition: background .15s, border-color .15s;
        }
        .brand-social a:hover { background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.6); }
        /* ============ Kolom formulir ============ */
        .form-col {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px 32px;
        }
        .form-box { width: 100%; max-width: 400px; }
        .form-kicker {
            font-size: 11px;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 14px;
        }
        .form-title {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 30px;
            line-height: 1.15;
            letter-spacing: -.01em;
            margin-bottom: 10px;
        }
        .form-sub { font-size: 14px; color: var(--ink-soft); margin-bottom: 30px; }
        .notice {
            border: 1px solid #ecc8c5;
            border-left: 3px solid var(--red);
            background: var(--red-wash);
            color: #7a1f1a;
            font-size: 13.5px;
            line-height: 1.55;
            padding: 12px 14px;
            border-radius: 0 var(--radius) var(--radius) 0;
            margin-bottom: 22px;
        }
        .notice ul { margin: 4px 0 0 18px; }
        .field { margin-bottom: 18px; }
        .field label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--ink-soft);
            margin-bottom: 8px;
        }
        .input-wrap { position: relative; }
        .input-wrap input {
            width: 100%;
            height: 48px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--card);
            padding: 0 44px 0 14px;
            font-size: 15px;
            color: var(--ink);
            transition: border-color .15s;
        }
        .input-wrap input::placeholder { color: #b6bdc8; }
        .input-wrap input:focus {
            outline: none;
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(22,48,91,.12);
        }
        .toggle {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border: none;
            background: none;
            color: var(--muted);
            cursor: pointer;
            border-radius: 6px;
            font-size: 14px;
        }
        .toggle:hover { color: var(--ink); background: #f1efe9; }
        .toggle:focus-visible, .btn-submit:focus-visible, .back-link:focus-visible {
            outline: 2px solid var(--navy);
            outline-offset: 2px;
        }
        .btn-submit {
            width: 100%;
            height: 48px;
            border: 1px solid var(--navy-deep);
            border-radius: var(--radius);
            background: var(--navy);
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 26px;
            transition: background .15s;
        }
        .btn-submit:hover { background: var(--navy-deep); }
        .form-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px 12px;
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
            font-size: 12.5px;
            color: var(--muted);
        }
        .back-link {
            color: var(--navy);
            text-decoration: none;
            font-weight: 500;
            white-space: nowrap;
        }
        .back-link:hover { text-decoration: underline; }
        @media (max-width: 860px) {
            body { grid-template-columns: 1fr; grid-template-rows: auto minmax(0, 1fr); }
            .brand-panel { padding: 34px 28px 30px; }
            .brand-panel::after { inset: 8px; }
            .brand-facts, .brand-foot { display: none; }
            .brand-name { font-size: 28px; margin-bottom: 6px; }
            .brand-tagline { font-size: 13.5px; }
            .brand-kicker { margin-bottom: 18px; }
            .form-col { padding: 40px 24px 48px; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <aside class="brand-panel" aria-label="Identitas sekolah">
        <div class="brand-kicker">Panel Administrator</div>
        <div class="brand-name"><?= esc($settings['site_name'] ?? 'Sekolah') ?></div>
        <p class="brand-tagline"><?= esc($settings['site_tagline'] ?? '') ?></p>
        <ul class="brand-facts">
            <li><span class="k">Akreditasi</span><span class="v"><?= esc(($settings['accreditation'] ?? '') !== '' ? $settings['accreditation'] : '—') ?></span></li>
            <li><span class="k">Kurikulum</span><span class="v">Merdeka</span></li>
            <li><span class="k">Akses</span><span class="v">Khusus petugas</span></li>
        </ul>
        <?php
        $__phone = trim((string) ($settings['contact_phone'] ?? ''));
        $__email = trim((string) ($settings['contact_email'] ?? ''));
        $__addr  = trim((string) ($settings['contact_address'] ?? ''));
        $__socials = [];
        foreach (['social_facebook' => ['Facebook', 'fab fa-facebook-f'], 'social_instagram' => ['Instagram', 'fab fa-instagram'], 'social_youtube' => ['YouTube', 'fab fa-youtube'], 'social_tiktok' => ['TikTok', 'fab fa-tiktok']] as $__sk => $__meta) {
            $__su = trim((string) ($settings[$__sk] ?? ''));
            if ($__su !== '' && $__su !== '#') $__socials[$__sk] = [$__su, $__meta[0], $__meta[1]];
        }
        ?>
        <?php if ($__phone !== '' || $__email !== '' || $__addr !== '' || !empty($__socials)): ?>
        <div class="brand-contact">
            <div class="k">Kontak Sekolah</div>
            <ul>
                <?php if ($__addr !== ''): ?><li><?= esc($__addr) ?></li><?php endif; ?>
                <?php if ($__phone !== ''): ?><li><a href="tel:<?= esc(preg_replace('/[^+\d]/', '', $__phone)) ?>"><?= esc($__phone) ?></a></li><?php endif; ?>
                <?php if ($__email !== ''): ?><li><a href="mailto:<?= esc($__email) ?>"><?= esc($__email) ?></a></li><?php endif; ?>
            </ul>
            <?php if (!empty($__socials)): ?>
            <div class="brand-social">
                <?php foreach ($__socials as $__s): ?>
                <a href="<?= esc($__s[0]) ?>" target="_blank" rel="noopener" aria-label="<?= esc($__s[1]) ?>" title="<?= esc($__s[1]) ?>"><i class="<?= esc($__s[2]) ?>" aria-hidden="true"></i></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="brand-foot">ZEIN SCHOOL · Dikembangkan oleh <strong>Zein Group</strong><br><small>Pondasi CMS Sekolahku <?= esc(defined('APP_VERSION') ? APP_VERSION : '') ?> (MIT) oleh <a href="https://sekolahku.web.id/" target="_blank" rel="noopener" style="color:#c3cede">sekolahku.web.id</a></small></div>
    </aside>

    <main class="form-col">
        <div class="form-box">
            <div class="form-kicker">Masuk</div>
            <h1 class="form-title">Selamat datang kembali.</h1>
            <p class="form-sub">Masuk untuk mengelola konten website sekolah.</p>

            <?php $loginError = session()->getFlashdata('error'); $loginErrors = session()->getFlashdata('errors'); ?>
            <?php if ($loginError || $loginErrors): ?>
                <div class="notice" role="alert">
                    <?php if ($loginError): ?><?= esc($loginError) ?><?php endif; ?>
                    <?php if ($loginErrors): ?>
                        <ul><?php foreach ((array) $loginErrors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form action="/login/attempt" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="field">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <input type="text" name="username" id="username" placeholder="Nama pengguna Anda" required autofocus autocomplete="username" value="<?= esc(old('username')) ?>">
                    </div>
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="input-wrap">
                        <input type="password" name="password" id="password" placeholder="••••••••" required autocomplete="current-password">
                        <button type="button" class="toggle" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false" tabindex="-1">
                            <i class="far fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn-submit">
                    Masuk <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </button>
            </form>

            <div class="form-meta">
                <span>&copy; <?= date('Y') ?> <?= esc($settings['site_name'] ?? '') ?></span>
                <a class="back-link" href="<?= base_url('/') ?>">&larr; Kembali ke situs</a>
            </div>
        </div>
    </main>

    <script>
    (function() {
        var btn = document.getElementById('togglePassword');
        var input = document.getElementById('password');
        if (!btn || !input) return;
        btn.addEventListener('click', function() {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            var icon = btn.querySelector('i');
            if (icon) icon.className = show ? 'far fa-eye-slash' : 'far fa-eye';
            input.focus();
        });
    })();
    </script>
</body>
</html>
