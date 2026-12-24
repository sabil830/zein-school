<?php

namespace App\Controllers;

use App\Libraries\Plus as PlusLib;
use CodeIgniter\HTTP\RedirectResponse;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Halaman publik fitur Plus: PTSP, jadwal sholat, cek kelulusan,
 * pendaftaran alumni. (Zein School, basis v3.2.0 MIT.)
 */
class Plus extends BaseController
{
    private function baseData(string $title): array
    {
        PlusLib::ensureInstalled();
        helper('plus');
        return array_merge(plus_site(), [
            'page_title' => $title,
            'plus' => PlusLib::settings(),
        ]);
    }

    // ---------------- Jenjang & PPDB yayasan ----------------

    /** Halaman indeks jenjang: 3 kartu MDT/MTs/MA (tujuan menu Jenjang). */
    public function jenjangIndex(): string
    {
        $data = $this->baseData('Jenjang Pendidikan');
        $data['units'] = PlusLib::allUnitSettings();
        $data['yayasan'] = PlusLib::yayasanProfile();
        return view('plus/jenjang_index', $data);
    }

    /** Rute lama /jenjang/ma -> web utuh /ma (301). */
    public function jenjang(string $slug): RedirectResponse
    {
        if (!isset(PlusLib::UNITS[$slug])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return redirect()->to('/' . $slug, 301);
    }

    /** Data bersama web utuh per jenjang (/mdt, /mts, /ma). */
    private function unitData(string $slug, string $title): array
    {
        if (!isset(PlusLib::UNITS[$slug])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $unit = PlusLib::unitSettings($slug);
        $data = $this->baseData($title);
        $data['unit'] = $unit;
        $data['units'] = PlusLib::allUnitSettings();
        $db = PlusLib::db();
        $data['news'] = $db->table('news')->where('status', 'published')
            ->where('jenjang', $slug)->orderBy('published_at', 'DESC')
            ->limit(30)->get()->getResultArray();
        $data['events'] = $db->tableExists('events')
            ? $db->table('events')->where('show', 1)->where('jenjang', $slug)
                ->orderBy('event_date', 'ASC')->limit(30)->get()->getResultArray()
            : [];
        $data['achievements'] = $db->table('achievements')->where('show', 1)
            ->where('jenjang', $slug)->orderBy('sort_order', 'ASC')
            ->limit(30)->get()->getResultArray();
        $data['galleries'] = $db->table('galleries')->where('show', 1)
            ->where('jenjang', $slug)->orderBy('sort_order', 'ASC')
            ->limit(40)->get()->getResultArray();
        $data['teachers'] = $db->table('teachers')->where('show', 1)
            ->where("FIND_IN_SET(" . $db->escape($slug) . ", jenjang)")
            ->orderBy('sort_order', 'ASC')->limit(60)->get()->getResultArray();
        $data['programs_list'] = $db->table('programs')->where('show', 1)
            ->where('jenjang', $slug)->orderBy('sort_order', 'ASC')
            ->limit(30)->get()->getResultArray();
        return $data;
    }

    /** Homepage utuh khusus jenjang: /mdt, /mts, /ma. */
    public function unitHome(string $slug): string
    {
        $unit = PlusLib::unitSettings($slug);
        $data = $this->unitData($slug, $unit['name']);
        foreach (['news' => 6, 'events' => 4, 'teachers' => 8,
                  'achievements' => 6, 'galleries' => 8] as $k => $n) {
            $data[$k] = array_slice($data[$k], 0, $n);
        }
        return view('plus/unit_home', $data);
    }

    /** Sub-halaman mode jenjang: profil/berita/guru/agenda/prestasi/galeri/ppdb. */
    public function unitPage(string $slug, string $page): string
    {
        $unit = PlusLib::unitSettings($slug);
        $pages = [
            'profil'   => ['Profil ' . $unit['name'], $unit['desc']],
            'berita'   => ['Berita ' . $unit['name'], 'Kabar dan kegiatan ' . $unit['name'] . '.'],
            'guru'     => ['Guru ' . $unit['name'], 'Pendidik dan tenaga kependidikan ' . $unit['name'] . '.'],
            'agenda'   => ['Agenda ' . $unit['name'], 'Jadwal kegiatan ' . $unit['name'] . '.'],
            'prestasi' => ['Prestasi ' . $unit['name'], 'Capaian peserta didik ' . $unit['name'] . '.'],
            'galeri'   => ['Galeri ' . $unit['name'], 'Dokumentasi kegiatan ' . $unit['name'] . '.'],
            'ppdb'     => ['PPDB ' . $unit['name'], 'Penerimaan peserta didik baru ' . $unit['name'] . '.'],
        ];
        if (!isset($pages[$page])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = $this->unitData($slug, $pages[$page][0]);
        $data['page'] = $page;
        $data['page_heading'] = $pages[$page][0];
        $data['page_lead'] = $pages[$page][1];
        return view('plus/unit_page', $data);
    }

    /** Artikel berita dibuka dalam identitas jenjangnya: /ma/berita/<slug>. */
    public function unitNews(string $slug, string $newsSlug): string
    {
        $data = $this->unitData($slug, 'Berita');
        $article = null;
        foreach ($data['news'] as $row) {
            if (($row['slug'] ?? '') === $newsSlug) {
                $article = $row;
                break;
            }
        }
        if ($article === null) {
            $article = PlusLib::db()->table('news')->where('status', 'published')
                ->where('jenjang', $slug)->where('slug', $newsSlug)
                ->get()->getRowArray();
        }
        if ($article === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data['page_title'] = $article['title'];
        $data['article'] = $article;
        $data['related'] = array_values(array_filter(
            $data['news'],
            static fn ($r) => ($r['slug'] ?? '') !== $newsSlug
        ));
        $data['related'] = array_slice($data['related'], 0, 4);
        return view('plus/unit_news', $data);
    }

    public function yayasanProfile(): string
    {
        $data = $this->baseData('Profil Yayasan');
        $data['yayasan'] = PlusLib::yayasanProfile();
        $data['units'] = PlusLib::allUnitSettings();
        return view('plus/profil_yayasan', $data);
    }

    public function ppdb(): string
    {
        $data = $this->baseData('PPDB / SPMB');
        $data['units'] = PlusLib::allUnitSettings();
        return view('plus/ppdb', $data);
    }

    // ---------------- PTSP ----------------

    public function ptsp(): string
    {
        $data = $this->baseData('PTSP Online');
        $data['services'] = PlusLib::PTSP_SERVICES;
        $data['jenjang'] = PlusLib::normalizeJenjang($this->request->getGet('jenjang'));
        $data['result_code'] = session()->getFlashdata('ptsp_code');
        return view('plus/ptsp', $data);
    }

    public function ptspSubmit(): RedirectResponse
    {
        PlusLib::ensureInstalled();

        // Honeypot anti-spam: kolom tersembunyi harus kosong.
        if (trim((string) $this->request->getPost('website')) !== '') {
            return redirect()->to('/ptsp')->with('success', 'Terima kasih.');
        }

        // Rate limit per IP: maks 5 pengajuan / 10 menit.
        $throttler = service('throttler');
        if ($throttler->check('ptsp-' . $this->request->getIPAddress(), 5, 600) === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Terlalu banyak pengajuan dari perangkat ini. Coba lagi beberapa menit lagi.');
        }

        $service = trim((string) $this->request->getPost('service'));
        $jenjang = PlusLib::normalizeJenjang($this->request->getPost('jenjang'));
        $name = trim((string) $this->request->getPost('name'));
        $whatsapp = PlusLib::waNumber((string) $this->request->getPost('whatsapp'));
        $message = trim((string) $this->request->getPost('message'));

        $errors = [];
        if (!in_array($service, PlusLib::PTSP_SERVICES, true)) {
            $errors[] = 'Pilih jenis layanan.';
        }
        if (mb_strlen($name) < 3 || mb_strlen($name) > 120) {
            $errors[] = 'Nama wajib diisi (3–120 karakter).';
        }
        if (!preg_match('/^62\d{8,13}$/', $whatsapp)) {
            $errors[] = 'Nomor WhatsApp tidak valid. Contoh: 085229664661.';
        }
        if (mb_strlen($message) < 5 || mb_strlen($message) > 2000) {
            $errors[] = 'Keperluan wajib diisi (5–2000 karakter).';
        }

        // Lampiran opsional: maks 2 MB, hanya pdf/jpg/png, disimpan di
        // writable/ptsp (di luar folder publik), nama acak.
        $attachmentName = null;
        $file = $this->request->getFile('attachment');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid()) {
                $errors[] = 'Lampiran gagal diunggah.';
            } elseif ($file->getSize() > 2 * 1024 * 1024) {
                $errors[] = 'Lampiran maksimal 2 MB.';
            } else {
                $mime = $file->getMimeType();
                $extMap = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
                if (!isset($extMap[$mime])) {
                    $errors[] = 'Lampiran hanya boleh PDF, JPG, atau PNG.';
                } else {
                    $attachmentName = bin2hex(random_bytes(16)) . '.' . $extMap[$mime];
                }
            }
        }

        if ($errors !== []) {
            return redirect()->back()->withInput()->with('error', implode(' ', $errors));
        }

        if ($attachmentName !== null && $file !== null) {
            $dir = WRITEPATH . 'ptsp';
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file->move($dir, $attachmentName);
        }

        $code = PlusLib::ptspCode();
        PlusLib::db()->table('plus_ptsp')->insert([
            'code' => $code,
            'service' => $service,
            'jenjang' => $jenjang,
            'name' => $name,
            'whatsapp' => $whatsapp,
            'message' => $message,
            'attachment' => $attachmentName,
            'status' => 'Diterima',
            'ip_address' => $this->request->getIPAddress(),
        ]);

        return redirect()->to('/ptsp')
            ->with('success', 'Pengajuan diterima. Simpan kode registrasi Anda: ' . $code)
            ->with('ptsp_code', $code);
    }

    public function ptspCheck(): string
    {
        $data = $this->baseData('Cek Status PTSP');
        $data['result'] = null;
        $data['searched'] = false;

        $code = strtoupper(trim((string) $this->request->getGet('code')));
        $whatsapp = PlusLib::waNumber((string) $this->request->getGet('whatsapp'));
        if ($code !== '' && $whatsapp !== '') {
            $data['searched'] = true;
            $row = PlusLib::db()->table('plus_ptsp')
                ->where('code', $code)
                ->where('whatsapp', $whatsapp)
                ->get()->getRowArray();
            $data['result'] = $row;
        }
        $data['code'] = $code;
        return view('plus/ptsp_cek', $data);
    }

    // ---------------- Jadwal sholat ----------------

    public function prayer(): string
    {
        $data = $this->baseData('Jadwal Sholat');
        $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
        $data['today'] = PlusLib::prayerTimes($now);
        $data['next'] = PlusLib::nextPrayer($now);
        $data['date_label'] = $now->format('d-m-Y');
        $data['city'] = $data['plus']['plus_prayer_city'];
        return view('plus/jadwal_sholat', $data);
    }

    // ---------------- Cek kelulusan ----------------

    public function graduation(): string
    {
        $data = $this->baseData('Cek Kelulusan');
        $j = PlusLib::normalizeJenjang($this->request->getGet('jenjang'));
        $data['jenjang'] = $j === 'yayasan' ? 'mts' : $j;
        $data['result'] = null;
        $data['searched'] = false;
        return view('plus/cek_kelulusan', $data);
    }

    public function graduationCheck(): string
    {
        $data = $this->baseData('Cek Kelulusan');
        $data['searched'] = true;
        $data['result'] = null;

        // Rate limit: maks 10 cek / 5 menit per IP.
        $throttler = service('throttler');
        if ($throttler->check('kelulusan-' . $this->request->getIPAddress(), 10, 300) === false) {
            $data['error'] = 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.';
            return view('plus/cek_kelulusan', $data);
        }

        $jenjang = PlusLib::normalizeJenjang($this->request->getPost('jenjang'));
        if ($jenjang === 'yayasan') {
            $jenjang = 'mts';
        }
        $data['jenjang'] = $jenjang;
        $nisn = preg_replace('/\D+/', '', (string) $this->request->getPost('nisn')) ?? '';
        $birth = trim((string) $this->request->getPost('birth_date'));

        if ($nisn === '' || $birth === '') {
            $data['error'] = 'NISN dan tanggal lahir wajib diisi.';
            return view('plus/cek_kelulusan', $data);
        }

        $row = PlusLib::db()->table('plus_graduations')
            ->where('jenjang', $jenjang)
            ->where('nisn', $nisn)
            ->where('birth_date', $birth)
            ->get()->getRowArray();

        $data['result'] = $row;
        return view('plus/cek_kelulusan', $data);
    }

    // ---------------- Pendaftaran alumni ----------------

    public function alumni(): string
    {
        $data = $this->baseData('Pendaftaran Alumni');
        $j = PlusLib::normalizeJenjang($this->request->getGet('jenjang'));
        $data['jenjang'] = $j === 'yayasan' ? 'mts' : $j;
        return view('plus/alumni', $data);
    }

    public function alumniSubmit(): RedirectResponse
    {
        PlusLib::ensureInstalled();

        if (trim((string) $this->request->getPost('website')) !== '') {
            return redirect()->to('/pendaftaran-alumni')->with('success', 'Terima kasih.');
        }

        $throttler = service('throttler');
        if ($throttler->check('alumni-' . $this->request->getIPAddress(), 5, 600) === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Terlalu banyak pendaftaran dari perangkat ini. Coba lagi nanti.');
        }

        $name = trim((string) $this->request->getPost('name'));
        $jenjang = PlusLib::normalizeJenjang($this->request->getPost('jenjang'));
        if ($jenjang === 'yayasan') {
            $jenjang = 'mts';
        }
        $year = trim((string) $this->request->getPost('grad_year'));
        $whatsapp = PlusLib::waNumber((string) $this->request->getPost('whatsapp'));
        $occupation = trim((string) $this->request->getPost('occupation'));
        $address = trim((string) $this->request->getPost('address'));

        $errors = [];
        if (mb_strlen($name) < 3 || mb_strlen($name) > 120) {
            $errors[] = 'Nama wajib diisi.';
        }
        if (!preg_match('/^(19|20)\d{2}$/', $year)) {
            $errors[] = 'Tahun lulus tidak valid.';
        }
        if (!preg_match('/^62\d{8,13}$/', $whatsapp)) {
            $errors[] = 'Nomor WhatsApp tidak valid.';
        }
        if (mb_strlen($occupation) > 160 || mb_strlen($address) > 255) {
            $errors[] = 'Isian terlalu panjang.';
        }
        if ($errors !== []) {
            return redirect()->back()->withInput()->with('error', implode(' ', $errors));
        }

        PlusLib::db()->table('plus_alumni')->insert([
            'name' => $name,
            'jenjang' => $jenjang,
            'grad_year' => $year,
            'whatsapp' => $whatsapp,
            'occupation' => $occupation !== '' ? $occupation : null,
            'address' => $address !== '' ? $address : null,
            'ip_address' => $this->request->getIPAddress(),
        ]);

        return redirect()->to('/pendaftaran-alumni')
            ->with('success', 'Terima kasih, data alumni Anda sudah tercatat.');
    }
}
