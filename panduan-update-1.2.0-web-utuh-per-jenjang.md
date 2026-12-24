# Panduan Update Zein School 1.2.0 — Web Utuh per Jenjang

Update ini membuat tiap jenjang punya website utuh sendiri di dalam satu
domain yayasan, tetap satu aplikasi dan satu panel admin:

- `sbm.zmz.my.id/mdt` — web utuh MDT Sabilul Muttaqin
- `sbm.zmz.my.id/mts` — web utuh MTs Sabilul Muttaqin
- `sbm.zmz.my.id/ma` — web utuh MA Sabilul Muttaqin

Di dalam tiap web jenjang ada: Beranda, Profil, Berita, Guru, Agenda,
Prestasi, Galeri, PPDB, dan PTSP khusus jenjang itu
(contoh: `/ma/berita`, `/ma/guru`, `/ma/ppdb`). Artikel berita jenjang
dibuka tetap beridentitas jenjangnya (contoh: `/ma/berita/judul-berita`).
Ada tombol kembali ke website Yayasan dan pindah MDT/MTs/MA di bagian atas.
WhatsApp, CBT & E-Learning, dan Jadwal Sholat tetap ada di semua jenjang.

Homepage yayasan tetap gabungan seperti sebelumnya; kartu jenjang dan menu
Jenjang sekarang mengarah ke `/mdt`, `/mts`, `/ma`. Alamat lama
`/jenjang/ma` dan seterusnya otomatis dialihkan (301) ke `/ma`.

## Cara memasang

1. **Backup dulu** file website dan database (seperti update sebelumnya).
2. Timpa isi folder `zein-school/` dari paket update ini ke instalasi
   yang sudah ada. Pastikan folder `public/css/` ikut tertimpa.
   File `.env` Anda tidak ada di paket ini, jadi tidak tertimpa.
3. Buka homepage yayasan sekali. Menu jenjang lama otomatis diarahkan ke
   alamat baru; tidak ada data yang dihapus.
4. Cek `sbm.zmz.my.id/ma`, `/mts`, dan `/mdt` dari HP. Bila tampilan
   masih lama, muat ulang halaman (cache browser).

## Cara mengisi kontennya (satu panel admin, tanpa duplikasi)

Tidak ada pengaturan baru yang wajib diisi. Semua memakai data yang sudah
ada:

- **Berita, guru, agenda, prestasi, galeri, program**: isi sekali seperti
  biasa, lalu pilih **label jenjang**-nya. Konten berlabel MA tampil di
  web MA dan di gabungan yayasan; begitu juga MDT/MTs. Guru boleh
  dicentang lebih dari satu jenjang.
- **Nama jenjang, kepala, sambutan, visi-misi, statistik, PPDB per
  jenjang**: dari Admin → Plus → Pengaturan Plus, sama seperti sebelumnya.
  Inilah yang menjadi identitas web jenjangnya.
- Bagian yang masih kosong (sambutan kepala, statistik 0, berita belum
  ada) **disembunyikan rapi**, tidak tampil angka 0 atau tulisan
  "belum diisi admin". Jadi web jenjang yang datanya belum lengkap tetap
  terlihat bersih, dan makin lengkap begitu datanya diisi.
- **PTSP, cek kelulusan, pendaftaran alumni** yang dibuka dari web
  jenjang otomatis terpilih jenjangnya.

## Catatan

- Ini bukan subdomain dan bukan tiga aplikasi: tidak perlu atur DNS,
  sertifikat, atau login admin tambahan.
- Data lama (berita, menu, pengaturan, PTSP, alumni, kelulusan) tidak
  diubah isinya oleh update ini.
