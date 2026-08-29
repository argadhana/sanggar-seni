# Manual Book Website Sanggar Seni

Dokumen ini adalah panduan resmi untuk penggunaan dan pengelolaan website Sanggar Seni. Isi manual mencakup sisi publik, sisi admin/CMS, alur kerja yang disarankan, serta panduan pembuatan dokumentasi visual dan video.

## Daftar Isi

1. [Tujuan Sistem](#tujuan-sistem)
2. [Struktur Website](#struktur-website)
3. [Akses dan Kredensial Demo](#akses-dan-kredensial-demo)
4. [Peta Alur Utama](#peta-alur-utama)
5. [Fitur Sisi Publik](#fitur-sisi-publik)
6. [Fitur Sisi Admin](#fitur-sisi-admin)
7. [Alur Operasional yang Disarankan](#alur-operasional-yang-disarankan)
8. [Aset Visual Dokumentasi](#aset-visual-dokumentasi)
9. [Storyboard Video Manual](#storyboard-video-manual)
10. [Troubleshooting](#troubleshooting)

## Tujuan Sistem

Website ini dirancang untuk:

- menampilkan identitas sanggar seni secara lebih artistik dan terkurasi
- menampilkan karya seni multi-format, bukan hanya karya visual
- mengelola profil seniman, event, jurnal, dan kontak secara terpusat
- menyediakan alur registrasi event yang jelas, termasuk pembayaran dan kuota
- memberi admin CMS yang praktis untuk pengelolaan harian

## Struktur Website

Website dibagi menjadi dua area:

### 1. Area publik

- Beranda
- Galeri
- Detail Karya
- Seniman
- Detail Seniman
- Agenda & Event
- Detail Event
- Registrasi Event
- Jurnal
- Detail Jurnal
- Kontak

### 2. Area admin/CMS

- Ringkasan dashboard
- Beranda & Identitas
- Halaman Galeri
- Halaman Seniman
- Halaman Agenda
- Manajemen Karya
- Manajemen Seniman
- Manajemen Event
- Registrasi Event
- Manajemen Jurnal & Berita

## Akses dan Kredensial Demo

URL penting:

- Publik: `http://localhost/`
- Login admin: `http://localhost/admin/login`
- Dashboard admin: `http://localhost/admin/dashboard`

Kredensial demo hasil seeder:

- Email: `admin@artmajesty.com`
- Password: `password`

## Peta Alur Utama

### Alur pengunjung

![Peta Navigasi Publik](./assets/diagrams/public-navigation.svg)

### Alur operasional admin

![Peta Operasional Admin](./assets/diagrams/admin-operations.svg)

### Alur registrasi, pembayaran, dan kuota event

![Alur Registrasi Event](./assets/diagrams/event-registration-flow.svg)

## Fitur Sisi Publik

### Beranda

Fungsi:

- menampilkan identitas dan tone website
- menampilkan hero utama
- menampilkan curated collection
- menampilkan spotlight karya, seniman, dan event

Yang dapat diatur dari CMS:

- nama situs
- tagline
- hero title, eyebrow, description
- CTA utama dan CTA sekunder
- spotlight karya
- motion artwork
- highlight artist
- highlight event

Screenshot:

![Beranda Publik](./assets/screenshots/public-home-capture.png)

### Galeri

Fungsi:

- menampilkan semua karya published
- menampilkan featured entry
- menampilkan grid karya yang lebih editorial

Yang dapat diatur dari CMS:

- eyebrow halaman galeri
- judul banner galeri
- deskripsi banner galeri
- karya unggulan galeri

Screenshot:

![Halaman Galeri](./assets/screenshots/public-gallery-capture.png)

### Detail Karya

Sistem karya mendukung format:

- visual
- poetry
- dance
- pantomime
- drama
- music
- audio
- video_performance
- text
- mixed

Konten yang dapat ditampilkan pada detail karya:

- image
- video URL
- external embed URL
- audio URL
- text content
- excerpt
- metadata karya

### Seniman

Fungsi:

- menampilkan direktori seniman
- menampilkan spotlight seniman
- menampilkan narasi artist page

Yang dapat diatur dari CMS:

- eyebrow halaman seniman
- judul banner seniman
- deskripsi banner seniman
- spotlight artist khusus halaman seniman

Screenshot:

![Halaman Seniman](./assets/screenshots/public-artists-capture.png)

### Agenda & Event

Fungsi:

- menampilkan list event mendatang
- menampilkan agenda highlight
- menampilkan harga atau label gratis
- menampilkan sisa slot bila ada kuota
- menampilkan kondisi pendaftaran masih buka atau sudah ditutup

Yang dapat diatur dari CMS:

- eyebrow halaman agenda
- judul banner agenda
- deskripsi banner agenda
- event highlight khusus halaman agenda

Screenshot:

![Halaman Agenda](./assets/screenshots/public-events-capture.png)

### Detail Event

Detail event menampilkan:

- judul dan tipe event
- tanggal
- venue atau lokasi
- deskripsi
- harga
- instruksi pembayaran
- tujuan pembayaran
- deadline registrasi
- kuota dan sisa slot

Catatan alur:

- tombol daftar otomatis hilang jika event penuh
- tombol daftar otomatis hilang jika registrasi sudah ditutup

### Registrasi Event

Aturan registrasi:

- event gratis: registrasi tanpa bukti bayar, payment status otomatis `verified`
- event berbayar: bukti pembayaran wajib, payment status awal `pending_review`

Kuota:

- event berbayar: slot dianggap terpakai saat pembayaran `verified`
- event gratis: slot dihitung dari registrasi valid sesuai aturan sistem

### Jurnal

Jenis konten:

- Kritik Seni
- Wawancara
- Berita

Fungsi:

- list artikel
- featured article
- detail artikel

### Kontak

Data yang dapat diatur:

- email
- telepon
- WhatsApp
- alamat
- jam operasional
- link peta
- CTA utama

## Fitur Sisi Admin

### Ringkasan Dashboard

Dashboard menampilkan:

- statistik karya, seniman, jurnal, event
- statistik registrasi dan pembayaran
- event mendatang
- registrasi terbaru
- panel `Perlu Perhatian`
- panel `Aksi Cepat`

Fungsi operasional:

- mempersingkat navigasi ke pekerjaan yang paling sering dilakukan
- membantu admin melihat status sistem secara cepat

Screenshot:

![Dashboard Admin](./assets/screenshots/admin-dashboard-capture.png)

### Pengaturan Halaman

CMS mendukung pengaturan terpisah untuk:

- Beranda & Identitas
- Halaman Galeri
- Halaman Seniman
- Halaman Agenda

Manfaat pemisahan:

- spotlight tiap halaman tidak saling menimpa
- copy halaman lebih mudah diatur sesuai konteks
- admin tidak bingung antara pengaturan beranda dan pengaturan halaman dalam

Screenshot:

![Pengaturan Beranda](./assets/screenshots/admin-homepage-capture.png)

![Pengaturan Halaman Galeri](./assets/screenshots/admin-gallery-page-capture.png)

![Pengaturan Halaman Seniman](./assets/screenshots/admin-artist-page-capture.png)

![Pengaturan Halaman Agenda](./assets/screenshots/admin-event-page-capture.png)

### Manajemen Karya

Fitur:

- tambah/edit/hapus karya
- search lokal
- filter status
- preview publik
- dukungan karya multi-format
- kategori fleksibel
- medium fleksibel

Field penting:

- title
- slug
- art form
- medium
- excerpt
- description
- text content
- audio URL
- video URL
- external embed URL
- performance duration
- alt text
- status
- artist
- category
- event terkait

Screenshot:

![Manajemen Karya](./assets/screenshots/admin-artworks-capture.png)

### Manajemen Seniman

Fitur:

- tambah/edit/hapus seniman
- search lokal
- filter status
- preview publik
- upload foto profil
- upload CV PDF

Field penting:

- first name
- last name
- slug
- biography
- philosophy
- instagram URL
- website URL
- meta title
- meta description
- status

Screenshot:

![Manajemen Seniman](./assets/screenshots/admin-artists-capture.png)

### Manajemen Event

Fitur:

- tambah/edit/hapus event
- search lokal
- filter status
- preview publik
- pengaturan event gratis/berbayar
- pengaturan instruksi pembayaran
- pengaturan tujuan pembayaran
- pengaturan deadline registrasi
- pengaturan kuota

Field penting:

- event type
- location type
- start date
- end date
- venue
- address
- map URL
- description
- is paid
- price
- currency
- payment instructions
- payment destination
- registration deadline
- capacity

Screenshot:

![Manajemen Event](./assets/screenshots/admin-events-capture.png)

### Registrasi Event

Fitur:

- pencarian nama, email, dan telepon pengunjung
- filter status kehadiran
- filter status pembayaran
- update status registrasi
- update status pembayaran
- lihat bukti pembayaran

Manfaat:

- mempermudah absensi
- mempermudah verifikasi pembayaran
- mempermudah follow-up pendaftar

### Notifikasi WhatsApp

Sistem sekarang mendukung integrasi ke `wa-gateway` self-hosted.

Trigger yang sudah diimplementasikan:

- admin menerima notifikasi saat user mengupload bukti pembayaran
- user menerima notifikasi saat pembayaran berubah menjadi `verified`
- user menerima notifikasi saat status registrasi berubah menjadi `confirmed`

Konfigurasi environment:

- `WA_GATEWAY_ENABLED`
- `WA_GATEWAY_URL`
- `WA_GATEWAY_PORT`
- `WA_GATEWAY_SESSION`
- `WA_GATEWAY_TIMEOUT`
- `WA_GATEWAY_ADMIN_NUMBERS`

Catatan implementasi:

- nomor user diambil dari `visitor_phone`
- nomor akan dinormalisasi ke format Indonesia (`62xxxxxxxxxx`)
- notifikasi tidak dikirim ulang bila status notifikasi sebelumnya sudah tercatat

### Jurnal & Berita

Fitur:

- tambah/edit/hapus artikel
- search lokal
- filter status
- preview publik
- featured image

Screenshot:

![Manajemen Jurnal](./assets/screenshots/admin-posts-capture.png)

## Alur Operasional yang Disarankan

### Rutinitas harian admin

1. Buka `Ringkasan`
2. Cek panel `Perlu Perhatian`
3. Cek event dan pembayaran yang menunggu review
4. Cek draft karya, seniman, atau jurnal
5. Update halaman publik bila ada sorotan baru

### Saat menambah karya baru

1. Buat data seniman bila belum ada
2. Tambah karya
3. Pilih format karya yang benar
4. Isi media pendukung sesuai format
5. Simpan draft
6. Preview
7. Publish

### Saat membuat event baru

1. Isi identitas event
2. Tentukan gratis atau berbayar
3. Jika berbayar, isi harga dan instruksi pembayaran
4. Isi deadline registrasi
5. Isi kuota event
6. Publish
7. Cek halaman agenda publik

### Saat memverifikasi pembayaran

1. Buka detail event
2. Cari pengunjung
3. Buka bukti pembayaran
4. Ubah payment status menjadi `verified`
5. Pastikan kuota ikut terhitung

## Aset Visual Dokumentasi

Screenshot nyata yang sudah tersedia:

- [public-home-capture.png](/Users/argadhana/Development/sanggar-seni/artisan-gallery/docs/manual-book/assets/screenshots/public-home-capture.png)
- [public-gallery-capture.png](/Users/argadhana/Development/sanggar-seni/artisan-gallery/docs/manual-book/assets/screenshots/public-gallery-capture.png)
- [public-artists-capture.png](/Users/argadhana/Development/sanggar-seni/artisan-gallery/docs/manual-book/assets/screenshots/public-artists-capture.png)
- [public-events-capture.png](/Users/argadhana/Development/sanggar-seni/artisan-gallery/docs/manual-book/assets/screenshots/public-events-capture.png)

Diagram dokumentasi:

- [public-navigation.svg](/Users/argadhana/Development/sanggar-seni/artisan-gallery/docs/manual-book/assets/diagrams/public-navigation.svg)
- [admin-operations.svg](/Users/argadhana/Development/sanggar-seni/artisan-gallery/docs/manual-book/assets/diagrams/admin-operations.svg)
- [event-registration-flow.svg](/Users/argadhana/Development/sanggar-seni/artisan-gallery/docs/manual-book/assets/diagrams/event-registration-flow.svg)

## Storyboard Video Manual

Panduan rekaman video tersedia di:

- [docs/manual-book/VIDEO-STORYBOARD.md](/Users/argadhana/Development/sanggar-seni/artisan-gallery/docs/manual-book/VIDEO-STORYBOARD.md)

## Troubleshooting

### Konten tidak muncul di publik

Periksa:

- status harus `published`
- slug valid
- relasi artist/category/event valid

### Event tidak bisa didaftarkan

Periksa:

- event masih `published`
- event belum lewat deadline registrasi
- event belum penuh

### Event berbayar gagal submit

Periksa:

- bukti pembayaran sudah diupload
- file berupa image

### Spotlight halaman tidak berubah

Periksa:

- spotlight dipilih pada halaman CMS yang benar
- item yang dipilih berstatus `published`

## Penutup

Manual ini dapat dipakai sebagai:

- buku panduan internal admin
- materi training operator
- dasar pembuatan PDF handbook
- dasar pembuatan video tutorial
