# Zein School — Zein Group

**Dikembangkan oleh Zein Group** (edisi modifikasi untuk Yayasan Sabilul Muttaqin —
MDT, MTs, dan MA — Pengabuan, Tanjung Jabung Barat, Jambi). Versi 1.2.0 Web Utuh per Jenjang (/mdt, /mts, /ma dalam satu domain yayasan).

## Kredit & lisensi (penting)

- **Pondasi: CMS Sekolahku v3.2.0** oleh pengembang aslinya
  ([sekolahku.web.id](https://sekolahku.web.id)), berlisensi **MIT**.
  Teks lisensi asli dipertahankan di file `LICENSE` dan tidak diubah.
- **Tema Madya v1.0.0** karya **Diki Siswanto (silirdev)**
  ([github.com/dikisiswanto/tema-madya](https://github.com/dikisiswanto/tema-madya)),
  berlisensi **MIT**; lisensinya ada di `app/Views/themes/madya/LICENSE`.
  Madya adalah penerus Tema Barka (untuk CMS Sekolahku v2) untuk v3.
  Gambar hero bawaan tema Sabilul berasal dari aset Tema Madya.
- **Edisi modifikasi + fitur tambahan (Plus) oleh Zein Group**: PTSP Online,
  jadwal sholat, slider hero, cek kelulusan, pendaftaran alumni, tombol
  WhatsApp melayang, pintu tunggal CBT & E-Learning (satu aplikasi, satu URL), kartu info, tema Sabilul,
  import tema zip, dan perbaikan bug. Bagian ini bukan karya pengembang
  CMS Sekolahku maupun silirdev.

## Fitur tambahan

| Fitur | Halaman publik | Admin |
|---|---|---|
| WhatsApp melayang | semua halaman | Pengaturan Plus |
| PTSP Online | `/ptsp`, cek status `/ptsp/cek` | Admin → Plus → PTSP |
| Jadwal sholat (hitung lokal, metode Kemenag) | `/jadwal-sholat` + widget homepage | Pengaturan Plus (koordinat/zona) |
| Slider hero | homepage | Admin → Plus → Slider Hero |
| Cek kelulusan (NISN + tanggal lahir) | `/cek-kelulusan` | Admin → Plus → Cek Kelulusan (+ impor CSV) |
| Pendaftaran alumni | `/pendaftaran-alumni` | Admin → Plus → Alumni (+ export CSV) |
| Pintu CBT & E-Learning (satu tombol, satu URL) | tombol melayang + tautan layanan homepage + menu/footer tema Madya | Pengaturan Plus (kosong = sembunyi) |
| Pencarian hero + kartu info | homepage | Pengaturan Plus |
| Import tema (.zip) | — | Admin → Plus → Import Tema |
| Yayasan 3 jenjang (MDT/MTs/MA) | `/jenjang/mdt`, `/jenjang/mts`, `/jenjang/ma`, kartu jenjang homepage | Pengaturan Plus (profil/statistik/PPDB per jenjang) |
| Label + saring jenjang | berita, agenda, prestasi, galeri, guru | pilihan jenjang di tiap form admin |
| Sambutan Ketua Yayasan | blok homepage (sembunyi bila kosong) + `/profil-yayasan` | Pengaturan Plus |
| PPDB 3 jenjang | `/ppdb` | Pengaturan Plus (info/link/WA per jenjang) |

Update dari versi sebelumnya: timpa file dengan paket update, migrasi
database berjalan otomatis (data lama berlabel Yayasan, tidak hilang).
Lihat panduan update yang menyertai paket.

Tema yang terpasang: **Sabilul** (default, khas madrasah), Nusantara,
Cakrawala, Lentera (bawaan CMS Sekolahku), dan **Madya** (silirdev).
Semua fitur Plus bekerja di semua tema. Ganti tema di
Pengaturan → Tema Tampilan atau Admin → Plus → Import Tema.

Catatan tema: CMS Sekolahku v3.2.0 bawaan hanya bisa menambah tema lewat
folder manual. Fitur Import Tema menerima zip tema v3
(`app/Views/themes/<nama>/theme.json` + `public/themes/<nama>/`, seperti
paket Tema Madya, atau folder tema sederhana `<nama>/theme.json`), maks
15 MB, dengan validasi keamanan (path traversal, symlink, PHP di folder
publik, dan file di luar struktur tema ditolak/diabaikan).
**Tema CMS Sekolahku v2 (mis. Barka) tidak kompatibel** dengan v3 karena
strukturnya berbeda (tanpa `theme.json`, tanpa `layouts/`+`pages/`).

## Pemasangan singkat

Lihat panduan lengkap yang menyertai paket ini. Ringkasnya: PHP 8.5+,
MariaDB/MySQL 8, impor `sekolahku_db.sql`, salin `env` menjadi `.env`
lalu isi database + `app.baseURL` + `encryption.key` baru, arahkan
document root Nginx/Apache ke folder `public/`. Tabel fitur Plus dibuat
otomatis saat aplikasi pertama dibuka (atau jalankan `PLUS.sql` manual).
Login admin pertama memakai akun bawaan paket dan **wajib ganti password**.

Data contoh: identitas awal Yayasan Sabilul Muttaqin (dapat diganti di
Pengaturan; nama ketua yayasan dan kepala tiap jenjang kosong untuk diisi admin) dan satu data kelulusan bertanda **DATA CONTOH** untuk uji —
hapus sebelum dipakai resmi.
