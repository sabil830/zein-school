# Zein School

Aplikasi website madrasah/sekolah **Zein School**, dikembangkan oleh **Zein Group**.
Pondasi: CMS Sekolahku v3.2.0 (lisensi MIT, lihat file LICENSE).

Versi saat ini: **1.2.0 — Web utuh per jenjang** (MDT, MTs, MA masing-masing
punya web utuh di /mdt, /mts, /ma, homepage yayasan tetap gabungan).

## Isi repo
- Kode web lengkap siap pasang (termasuk `vendor/`, tanpa perlu composer).
- `paket-update/` — paket update zip untuk instalasi yang sudah berjalan.
- `panduan-update-1.2.0-web-utuh-per-jenjang.md` — panduan update 1.2.0.
- `README-ZEIN-SCHOOL.md` — catatan fitur Zein School.

## Kebutuhan
PHP 8.5+, MySQL 8.0+ / MariaDB 10.11+.

## Update di server
Di folder web di server: `git pull` untuk menarik versi terbaru dari repo ini.
File `.env` dan isi `writable/` tidak ikut repo, jadi pengaturan server aman.
