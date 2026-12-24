<?php

namespace App\Controllers\Admin;

use App\Libraries\Plus as PlusLib;
use App\Models\SettingModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Panel admin fitur Plus: PTSP, slider, kelulusan, alumni, pengaturan Plus.
 */
class Plus extends BaseController
{
    public function initController($request, $response, $logger): void
    {
        parent::initController($request, $response, $logger);
        PlusLib::ensureInstalled();
        helper('plus');
    }

    // ---------------- PTSP ----------------

    public function ptsp(): string
    {
        $status = trim((string) $this->request->getGet('status'));
        $jenjang = strtolower(trim((string) $this->request->getGet('jenjang')));
        $builder = PlusLib::db()->table('plus_ptsp')->orderBy('id', 'DESC');
        if (in_array($status, PlusLib::PTSP_STATUSES, true)) {
            $builder->where('status', $status);
        }
        if (isset(PlusLib::JENJANG[$jenjang])) {
            $builder->where('jenjang', $jenjang);
        } else {
            $jenjang = '';
        }
        $this->data['title'] = 'PTSP Online';
        $this->data['rows'] = $builder->get()->getResultArray();
        $this->data['status'] = $status;
        $this->data['jenjang'] = $jenjang;
        $this->data['statuses'] = PlusLib::PTSP_STATUSES;
        return view('admin/plus/ptsp', $this->data);
    }

    public function ptspShow(int $id): string|RedirectResponse
    {
        $row = PlusLib::db()->table('plus_ptsp')->where('id', $id)->get()->getRowArray();
        if (!$row) {
            return redirect()->to('/admin/plus/ptsp')->with('error', 'Pengajuan tidak ditemukan.');
        }
        $this->data['title'] = 'Detail PTSP ' . $row['code'];
        $this->data['row'] = $row;
        $this->data['statuses'] = PlusLib::PTSP_STATUSES;
        return view('admin/plus/ptsp_detail', $this->data);
    }

    public function ptspUpdate(int $id): RedirectResponse
    {
        $status = trim((string) $this->request->getPost('status'));
        $note = trim((string) $this->request->getPost('admin_note'));
        if (!in_array($status, PlusLib::PTSP_STATUSES, true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }
        PlusLib::db()->table('plus_ptsp')->where('id', $id)->update([
            'status' => $status,
            'admin_note' => $note !== '' ? mb_substr($note, 0, 1000) : null,
        ]);
        return redirect()->to('/admin/plus/ptsp/' . $id)->with('success', 'Status pengajuan diperbarui.');
    }

    public function ptspAttachment(int $id): ResponseInterface|RedirectResponse
    {
        $row = PlusLib::db()->table('plus_ptsp')->where('id', $id)->get()->getRowArray();
        if (!$row || empty($row['attachment'])) {
            return redirect()->to('/admin/plus/ptsp')->with('error', 'Lampiran tidak ada.');
        }
        $path = WRITEPATH . 'ptsp/' . basename((string) $row['attachment']);
        if (!is_file($path)) {
            return redirect()->to('/admin/plus/ptsp')->with('error', 'File lampiran tidak ditemukan.');
        }
        return $this->response->download($path, null)->setFileName('lampiran-' . $row['code'] . '.' . pathinfo($path, PATHINFO_EXTENSION));
    }

    public function ptspDelete(int $id): RedirectResponse
    {
        $row = PlusLib::db()->table('plus_ptsp')->where('id', $id)->get()->getRowArray();
        if ($row && !empty($row['attachment'])) {
            $path = WRITEPATH . 'ptsp/' . basename((string) $row['attachment']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        PlusLib::db()->table('plus_ptsp')->where('id', $id)->delete();
        return redirect()->to('/admin/plus/ptsp')->with('success', 'Pengajuan dihapus.');
    }

    // ---------------- Slider ----------------

    public function slides(): string
    {
        $this->data['title'] = 'Slider Hero';
        $this->data['rows'] = PlusLib::db()->table('plus_slides')
            ->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
        return view('admin/plus/slides', $this->data);
    }

    public function slideCreate(): RedirectResponse
    {
        $data = $this->slideInput();
        if (is_string($data)) {
            return redirect()->back()->withInput()->with('error', $data);
        }
        PlusLib::db()->table('plus_slides')->insert($data);
        return redirect()->to('/admin/plus/slides')->with('success', 'Slide ditambahkan.');
    }

    public function slideUpdate(int $id): RedirectResponse
    {
        $data = $this->slideInput($id);
        if (is_string($data)) {
            return redirect()->back()->withInput()->with('error', $data);
        }
        PlusLib::db()->table('plus_slides')->where('id', $id)->update($data);
        return redirect()->to('/admin/plus/slides')->with('success', 'Slide diperbarui.');
    }

    public function slideDelete(int $id): RedirectResponse
    {
        PlusLib::db()->table('plus_slides')->where('id', $id)->delete();
        return redirect()->to('/admin/plus/slides')->with('success', 'Slide dihapus.');
    }

    /** @return array|string data siap simpan, atau pesan error */
    private function slideInput(?int $id = null): array|string
    {
        $title = trim((string) $this->request->getPost('title'));
        $subtitle = trim((string) $this->request->getPost('subtitle'));
        $btnText = trim((string) $this->request->getPost('button_text'));
        $btnUrl = trim((string) $this->request->getPost('button_url'));
        $sort = (int) $this->request->getPost('sort_order');
        $active = $this->request->getPost('is_active') ? 1 : 0;

        if ($btnUrl !== '' && is_dangerous_url($btnUrl)) {
            return 'URL tombol tidak aman.';
        }

        $image = null;
        if ($id !== null) {
            $old = PlusLib::db()->table('plus_slides')->where('id', $id)->get()->getRowArray();
            $image = $old['image'] ?? '';
        }

        $file = $this->request->getFile('image_file');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid() || $file->getSize() > 3 * 1024 * 1024) {
                return 'Gambar slide gagal diunggah atau lebih dari 3 MB.';
            }
            $mime = $file->getMimeType();
            $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($extMap[$mime])) {
                return 'Gambar slide hanya boleh JPG, PNG, atau WebP.';
            }
            $dir = FCPATH . 'uploads/slides';
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $name = bin2hex(random_bytes(10)) . '.' . $extMap[$mime];
            $file->move($dir, $name);
            $image = 'uploads/slides/' . $name;
        } else {
            $imageUrl = trim((string) $this->request->getPost('image_url'));
            if ($imageUrl !== '') {
                if (is_dangerous_url($imageUrl)) {
                    return 'URL gambar tidak aman.';
                }
                $image = $imageUrl;
            }
        }

        if ($image === null || $image === '') {
            return 'Gambar slide wajib diisi (upload atau URL/path).';
        }

        return [
            'title' => mb_substr($title, 0, 160),
            'subtitle' => mb_substr($subtitle, 0, 255),
            'button_text' => mb_substr($btnText, 0, 60),
            'button_url' => mb_substr($btnUrl, 0, 255),
            'image' => $image,
            'sort_order' => $sort,
            'is_active' => $active,
        ];
    }

    // ---------------- Kelulusan ----------------

    public function graduations(): string
    {
        $this->data['title'] = 'Data Kelulusan';
        $this->data['rows'] = PlusLib::db()->table('plus_graduations')
            ->orderBy('id', 'DESC')->get()->getResultArray();
        return view('admin/plus/graduations', $this->data);
    }

    public function graduationCreate(): RedirectResponse
    {
        $data = $this->graduationInput();
        if (is_string($data)) {
            return redirect()->back()->withInput()->with('error', $data);
        }
        $exists = PlusLib::db()->table('plus_graduations')->where('jenjang', $data['jenjang'])->where('nisn', $data['nisn'])->countAllResults() > 0;
        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'NISN sudah ada.');
        }
        PlusLib::db()->table('plus_graduations')->insert($data);
        return redirect()->to('/admin/plus/kelulusan')->with('success', 'Data kelulusan ditambahkan.');
    }

    public function graduationUpdate(int $id): RedirectResponse
    {
        $data = $this->graduationInput();
        if (is_string($data)) {
            return redirect()->back()->withInput()->with('error', $data);
        }
        $exists = PlusLib::db()->table('plus_graduations')
            ->where('jenjang', $data['jenjang'])
            ->where('nisn', $data['nisn'])->where('id !=', $id)->countAllResults() > 0;
        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'NISN sudah dipakai data lain.');
        }
        $data['is_sample'] = 0;
        PlusLib::db()->table('plus_graduations')->where('id', $id)->update($data);
        return redirect()->to('/admin/plus/kelulusan')->with('success', 'Data kelulusan diperbarui.');
    }

    public function graduationDelete(int $id): RedirectResponse
    {
        PlusLib::db()->table('plus_graduations')->where('id', $id)->delete();
        return redirect()->to('/admin/plus/kelulusan')->with('success', 'Data kelulusan dihapus.');
    }

    public function graduationImport(): RedirectResponse
    {
        $file = $this->request->getFile('csv_file');
        if ($file === null || !$file->isValid() || $file->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()->with('error', 'File CSV tidak valid atau lebih dari 2 MB.');
        }
        $handle = fopen($file->getTempName(), 'r');
        if ($handle === false) {
            return redirect()->back()->with('error', 'File CSV tidak bisa dibaca.');
        }
        $db = PlusLib::db();
        $inserted = 0;
        $skipped = 0;
        $first = true;
        while (($cols = fgetcsv($handle, 0, ',')) !== false) {
            if ($first) {
                $first = false;
                if (strtolower(trim((string) ($cols[0] ?? ''))) === 'nisn') {
                    continue; // baris header
                }
            }
            // Format: nisn,nama,tanggal_lahir(YYYY-MM-DD),kelas,tahun,status,catatan,jenjang(mdt/mts/ma, opsional)
            $nisn = preg_replace('/\D+/', '', (string) ($cols[0] ?? '')) ?? '';
            $name = trim((string) ($cols[1] ?? ''));
            $birth = trim((string) ($cols[2] ?? ''));
            if ($nisn === '' || $name === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $birth)) {
                $skipped++;
                continue;
            }
            $row = [
                'nisn' => $nisn,
                'name' => mb_substr($name, 0, 120),
                'birth_date' => $birth,
                'class_name' => mb_substr(trim((string) ($cols[3] ?? '')), 0, 60) ?: null,
                'grad_year' => mb_substr(trim((string) ($cols[4] ?? '')), 0, 10) ?: null,
                'status' => mb_substr(trim((string) ($cols[5] ?? 'Lulus')), 0, 30) ?: 'Lulus',
                'note' => mb_substr(trim((string) ($cols[6] ?? '')), 0, 255) ?: null,
                'jenjang' => PlusLib::normalizeJenjang($cols[7] ?? 'mts') === 'yayasan' ? 'mts' : PlusLib::normalizeJenjang($cols[7] ?? 'mts'),
                'is_sample' => 0,
            ];
            $exists = $db->table('plus_graduations')->where('jenjang', $row['jenjang'])->where('nisn', $nisn)->countAllResults() > 0;
            if ($exists) {
                $db->table('plus_graduations')->where('jenjang', $row['jenjang'])->where('nisn', $nisn)->update($row);
            } else {
                $db->table('plus_graduations')->insert($row);
            }
            $inserted++;
            if ($inserted > 5000) {
                break;
            }
        }
        fclose($handle);
        return redirect()->to('/admin/plus/kelulusan')
            ->with('success', "Impor selesai: {$inserted} data masuk/diperbarui, {$skipped} baris dilewati.");
    }

    /** @return array|string */
    private function graduationInput(): array|string
    {
        $nisn = preg_replace('/\D+/', '', (string) $this->request->getPost('nisn')) ?? '';
        $name = trim((string) $this->request->getPost('name'));
        $birth = trim((string) $this->request->getPost('birth_date'));
        if ($nisn === '' || $name === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $birth)) {
            return 'NISN, nama, dan tanggal lahir (YYYY-MM-DD) wajib diisi dengan benar.';
        }
        $jenjang = PlusLib::normalizeJenjang($this->request->getPost('jenjang'));
        return [
            'jenjang' => $jenjang === 'yayasan' ? 'mts' : $jenjang,
            'nisn' => $nisn,
            'name' => mb_substr($name, 0, 120),
            'birth_date' => $birth,
            'class_name' => mb_substr(trim((string) $this->request->getPost('class_name')), 0, 60) ?: null,
            'grad_year' => mb_substr(trim((string) $this->request->getPost('grad_year')), 0, 10) ?: null,
            'status' => mb_substr(trim((string) $this->request->getPost('status')) ?: 'Lulus', 0, 30),
            'note' => mb_substr(trim((string) $this->request->getPost('note')), 0, 255) ?: null,
            'is_sample' => 0,
        ];
    }

    // ---------------- Alumni ----------------

    public function alumni(): string
    {
        $this->data['title'] = 'Data Alumni';
        $this->data['rows'] = PlusLib::db()->table('plus_alumni')
            ->orderBy('id', 'DESC')->get()->getResultArray();
        return view('admin/plus/alumni', $this->data);
    }

    public function alumniExport(): ResponseInterface
    {
        $rows = PlusLib::db()->table('plus_alumni')->orderBy('id', 'ASC')->get()->getResultArray();
        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['nama', 'jenjang', 'tahun_lulus', 'whatsapp', 'pekerjaan_kuliah', 'alamat', 'terdaftar']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['name'], $r['jenjang'] ?? 'yayasan', $r['grad_year'], $r['whatsapp'], $r['occupation'], $r['address'], $r['created_at']]);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);
        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="alumni-' . date('Ymd') . '.csv"')
            ->setBody($csv);
    }

    public function alumniDelete(int $id): RedirectResponse
    {
        PlusLib::db()->table('plus_alumni')->where('id', $id)->delete();
        return redirect()->to('/admin/plus/alumni')->with('success', 'Data alumni dihapus.');
    }

    // ---------------- Pengaturan Plus ----------------

    public function settings(): string
    {
        $this->data['title'] = 'Pengaturan Plus';
        $this->data['plus'] = PlusLib::settings();
        $this->data['units'] = PlusLib::allUnitSettings();
        $this->data['yayasan'] = PlusLib::yayasanProfile();
        return view('admin/plus/settings', $this->data);
    }

    public function settingsSave(): RedirectResponse
    {
        $model = new SettingModel();
        $fields = [
            'plus_wa_number', 'plus_wa_message', 'plus_cbt_elearning_url',
            'plus_prayer_lat',
            'plus_prayer_lng', 'plus_prayer_tz', 'plus_prayer_city',
            'plus_spmb_status', 'plus_accreditation',
        ];
        foreach ($fields as $key) {
            $val = trim((string) $this->request->getPost($key));
            if (str_ends_with($key, '_url') && $val !== '' && is_dangerous_url($val)) {
                return redirect()->back()->withInput()->with('error', 'URL tidak aman: ' . $key);
            }
            $model->setSetting($key, mb_substr($val, 0, 255));
        }
        $model->setSetting('plus_wa_enabled', $this->request->getPost('plus_wa_enabled') ? '1' : '0');

        // Sambutan Ketua Yayasan + profil yayasan.
        foreach (['chair_name', 'chair_photo', 'chair_greeting', 'history', 'visi', 'misi', 'structure'] as $k) {
            $val = trim((string) $this->request->getPost('plus_yayasan_' . $k));
            if ($k === 'chair_photo' && $val !== '' && is_dangerous_url($val)) {
                return redirect()->back()->withInput()->with('error', 'URL foto ketua yayasan tidak aman.');
            }
            $model->setSetting('plus_yayasan_' . $k, mb_substr($val, 0, 8000));
        }
        $chairPhoto = $this->request->getFile('plus_yayasan_chair_photo_file');
        if ($chairPhoto !== null && $chairPhoto->getError() !== UPLOAD_ERR_NO_FILE) {
            $mime = $chairPhoto->isValid() ? $chairPhoto->getMimeType() : '';
            $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($extMap[$mime]) || $chairPhoto->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()->withInput()->with('error', 'Foto ketua yayasan harus JPG/PNG/WEBP maks 2 MB.');
            }
            $dir = FCPATH . 'uploads/yayasan';
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $name = 'ketua-yayasan-' . bin2hex(random_bytes(6)) . '.' . $extMap[$mime];
            $chairPhoto->move($dir, $name);
            $model->setSetting('plus_yayasan_chair_photo', 'uploads/yayasan/' . $name);
        }

        // Pengaturan per jenjang MDT/MTs/MA (profil, statistik, PPDB).
        $unitFields = ['name', 'desc', 'head', 'head_role', 'greeting', 'visi', 'misi', 'programs',
                       'stats_siswa', 'stats_guru', 'stats_prestasi', 'stats_alumni',
                       'ppdb_info', 'ppdb_url', 'ppdb_wa'];
        foreach (array_keys(PlusLib::UNITS) as $slug) {
            foreach ($unitFields as $k) {
                $key = 'plus_jenjang_' . $slug . '_' . $k;
                if ($this->request->getPost($key) === null) {
                    continue;
                }
                $val = trim((string) $this->request->getPost($key));
                if ($k === 'ppdb_url' && $val !== '' && is_dangerous_url($val)) {
                    return redirect()->back()->withInput()->with('error', 'URL PPDB tidak aman: ' . strtoupper($slug));
                }
                $model->setSetting($key, mb_substr($val, 0, 8000));
            }
        }
        return redirect()->to('/admin/plus/pengaturan')->with('success', 'Pengaturan Plus disimpan.');
    }

    // ---------- Import Tema ----------
    public function themes()
    {
        helper('theme');
        return view('admin/plus/themes', [
            'title' => 'Import Tema', 'themes' => theme_list(), 'active' => active_theme(),
            'success' => session()->getFlashdata('success'), 'error' => session()->getFlashdata('error'),
        ]);
    }

    public function themeActivate(string $name)
    {
        helper('theme');
        if (!isset(theme_list()[$name])) {
            return redirect()->to('/admin/plus/tema')->with('error', 'Tema tidak ditemukan.');
        }
        $db = \Config\Database::connect();
        $db->table('settings')->where('key', 'active_theme')->update(['value' => $name]);
        if ($db->affectedRows() === 0) {
            $db->table('settings')->insert(['key' => 'active_theme', 'value' => $name]);
        }
        return redirect()->to('/admin/plus/tema')->with('success', 'Tema "' . $name . '" diaktifkan.');
    }

    public function themeImport()
    {
        $file = $this->request->getFile('theme_zip');
        if (!$file || !$file->isValid() || $file->getSize() > 15 * 1024 * 1024
            || strtolower($file->getClientExtension()) !== 'zip') {
            return redirect()->to('/admin/plus/tema')->with('error', 'File harus .zip maksimal 15 MB.');
        }
        $zip = new \ZipArchive();
        if ($zip->open($file->getTempName()) !== true) {
            return redirect()->to('/admin/plus/tema')->with('error', 'Zip tidak bisa dibuka.');
        }
        $entries = [];
        $total = 0;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $st = $zip->statIndex($i);
            $name = str_replace('\\', '/', (string)$st['name']);
            $total += (int)$st['size'];
            // Tolak path traversal / absolut / symlink
            if ($name === '' || str_starts_with($name, '/') || preg_match('#(^|/)\.\.(/|$)#', $name)
                || preg_match('#^[a-z]:#i', $name)) {
                $zip->close();
                return redirect()->to('/admin/plus/tema')->with('error', 'Zip ditolak: path tidak aman (' . $name . ').');
            }
            $opsys = 0; $attr = 0;
            $zip->getExternalAttributesIndex($i, $opsys, $attr);
            if ($opsys === 3 && (($attr >> 16) & 0xF000) === 0xA000) {
                $zip->close();
                return redirect()->to('/admin/plus/tema')->with('error', 'Zip ditolak: mengandung symlink.');
            }
            $entries[] = ['name' => $name, 'size' => (int)$st['size'], 'idx' => $i];
        }
        if (count($entries) > 2000 || $total > 60 * 1024 * 1024) {
            $zip->close();
            return redirect()->to('/admin/plus/tema')->with('error', 'Zip ditolak: terlalu besar/banyak file.');
        }
        // Cari theme.json: pola Madya app/Views/themes/<nama>/theme.json atau sederhana <nama>/theme.json
        $themeName = null; $viewPrefix = null; $publicPrefix = null;
        foreach ($entries as $e) {
            if (preg_match('#^(?:[^/]+/)?app/Views/themes/([a-z0-9_-]+)/theme\.json$#i', $e['name'], $m)) {
                $themeName = strtolower($m[1]);
                $viewPrefix = substr($e['name'], 0, -strlen('theme.json'));
                break;
            }
        }
        if ($themeName === null) {
            foreach ($entries as $e) {
                if (preg_match('#^([a-z0-9_-]+)/theme\.json$#i', $e['name'], $m)) {
                    $themeName = strtolower($m[1]);
                    $viewPrefix = $m[1] . '/';
                    break;
                }
            }
        }
        if ($themeName === null) {
            $zip->close();
            return redirect()->to('/admin/plus/tema')->with('error', 'Zip ditolak: theme.json tidak ditemukan. Tema v2 (mis. Barka) tidak kompatibel dengan v3.');
        }
        if (in_array($themeName, ['nusantara', 'cakrawala', 'lentera', 'sabilul', 'madya'], true)) {
            $zip->close();
            return redirect()->to('/admin/plus/tema')->with('error', 'Nama tema "' . $themeName . '" sudah dipakai tema bawaan/terpasang.');
        }
        // prefix public: pola Madya public/themes/<nama>/ (relatif terhadap akar zip yang sama)
        $rootPrefix = '';
        if (preg_match('#^(.*/)?app/Views/themes/#', (string)$viewPrefix, $m)) {
            $rootPrefix = $m[1] ?? '';
            $publicPrefix = $rootPrefix . 'public/themes/' . $themeName . '/';
        }
        $allowedExt = ['php','css','js','json','md','txt','png','jpg','jpeg','gif','webp','svg','ico','woff','woff2','ttf','eot','map'];
        $viewDest = APPPATH . 'Views/themes/' . $themeName . '/';
        $pubDest = FCPATH . 'themes/' . $themeName . '/';
        $hasHome = false; $hasHeader = false; $hasFooter = false; $written = 0; $skipped = 0;
        foreach ($entries as $e) {
            $name = $e['name'];
            if (str_ends_with($name, '/')) continue;
            $dest = null; $rel = null;
            if (str_starts_with($name, (string)$viewPrefix)) {
                $rel = substr($name, strlen((string)$viewPrefix));
                $dest = $viewDest . $rel;
            } elseif ($publicPrefix && str_starts_with($name, $publicPrefix)) {
                $rel = substr($name, strlen($publicPrefix));
                if (strtolower(pathinfo($rel, PATHINFO_EXTENSION)) === 'php') {
                    $zip->close();
                    return redirect()->to('/admin/plus/tema')->with('error', 'Zip ditolak: file PHP di folder publik.');
                }
                $dest = $pubDest . $rel;
            } else {
                $skipped++; // mis. stub app/Views/pages/* gaya Madya: sengaja diabaikan
                continue;
            }
            $base = basename($rel);
            $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
            if ($base === '.htaccess' || $base === '.env' || !in_array($ext, $allowedExt, true)) {
                $zip->close();
                return redirect()->to('/admin/plus/tema')->with('error', 'Zip ditolak: file tidak diizinkan (' . $rel . ').');
            }
            if ($rel === 'pages/home.php') $hasHome = true;
            if ($rel === 'layouts/header.php') $hasHeader = true;
            if ($rel === 'layouts/footer.php') $hasFooter = true;
            $dir = dirname($dest);
            if (!is_dir($dir)) mkdir($dir, 0775, true);
            $content = $zip->getFromIndex($e['idx']);
            if ($content === false || file_put_contents($dest, $content) === false) {
                $zip->close();
                return redirect()->to('/admin/plus/tema')->with('error', 'Gagal menulis file tema: ' . $rel);
            }
            $written++;
        }
        $zip->close();
        if (!$hasHome || !$hasHeader || !$hasFooter) {
            return redirect()->to('/admin/plus/tema')->with('error', 'Tema terpasang sebagian tetapi tidak lengkap (wajib layouts/header.php, layouts/footer.php, pages/home.php). Jangan diaktifkan.');
        }
        // Suntik fitur Plus agar WA melayang + widget homepage jalan di tema import
        $footerFile = $viewDest . 'layouts/footer.php';
        $fc = (string)file_get_contents($footerFile);
        if (!str_contains($fc, 'plus_wa_float')) {
            $inject = "<?= plus_assets() ?>\n<?= plus_wa_float() ?>\n";
            $fc = str_contains($fc, '</body>') ? str_replace('</body>', $inject . '</body>', $fc) : $fc . $inject;
            file_put_contents($footerFile, $fc);
        }
        $homeFile = $viewDest . 'pages/home.php';
        $hc = (string)file_get_contents($homeFile);
        if (!str_contains($hc, 'plus/home_widgets') && preg_match("#include\\('themes/[^']+/layouts/header'\\)#", $hc)) {
            $hc = preg_replace("#(include\\('themes/[^']+/layouts/header'\\)[^\\n]*\\n)#", "$1<?= view('plus/home_widgets') ?>\n", $hc, 1);
            file_put_contents($homeFile, $hc);
        }
        return redirect()->to('/admin/plus/tema')->with('success',
            'Tema "' . $themeName . '" berhasil diimport (' . $written . ' file' . ($skipped ? ', ' . $skipped . ' file di luar struktur tema diabaikan' : '') . '). Klik Aktifkan untuk memakainya.');
    }

}
