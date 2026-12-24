# Product Requirements Document (PRD) — Portal Universitas Jarak Jauh

| Atribut | Nilai |
|---|---|
| Produk | Portal Web Universitas Jarak Jauh |
| Modul khusus | Pusat Bantuan (FAQ berkategori) |
| Versi dokumen | 1.0 |
| Status | Disetujui untuk menjadi acuan implementasi |
| Bahasa | Indonesia |
| Stack | Laravel 13, Blade, Tailwind CSS, Alpine.js |
| Database | MySQL (lokal), PostgreSQL 15+ / Supabase (produksi) |
| Penyimpanan media | Supabase Storage melalui API S3 (Data API Supabase nonaktif) |
| Deployment | Vercel dengan runtime FrankenPHP |

Dokumen ini hanya mendefinisikan kebutuhan. Dokumen ini tidak memuat kredensial, kode aplikasi, atau instruksi deployment terperinci.

---

## 1. Ringkasan, Tujuan, Ruang Lingkup, dan Di Luar Ruang Lingkup

### 1.1 Ringkasan

Portal Web Universitas Jarak Jauh adalah situs informasi publik yang dikelola oleh Admin melalui panel terproteksi. Pengunjung dapat membaca informasi universitas tanpa login, termasuk menggunakan **Pusat Bantuan** yang berisi FAQ (pertanyaan yang sering diajukan) yang dikelompokkan berdasarkan kategori. Seluruh konten hanya dapat ditambah, diubah, atau dihapus oleh Admin yang berhasil login.

### 1.2 Tujuan

1. Menyediakan kanal informasi resmi universitas yang terstruktur untuk berita, halaman profil/informasi, program studi, fasilitas, testimoni, hero slide beranda, dan tautan situs.
2. Menyediakan Pusat Bantuan yang memudahkan Pengunjung menemukan jawaban melalui pencarian kata kunci, filter kategori, dan tampilan accordion.
3. Menyediakan panel admin yang aman untuk mengelola seluruh konten, urutan tampil, dan status terbit konten.
4. Memastikan aplikasi berjalan konsisten pada MySQL lokal dan PostgreSQL produksi serta media tersimpan permanen di object storage karena filesystem Vercel tidak permanen.

### 1.3 Ruang Lingkup

- **Peran pengguna**: Pengunjung (tanpa login) dan Admin (login).
- **Tabel domain wajib (10 tabel)**: `users`, `posts`, `pages`, `study_programs`, `facilities`, `hero_slides`, `testimonials`, `site_links`, `faq_categories`, `faqs`.
- **Fitur publik**: beranda, daftar dan detail berita, halaman statis, daftar dan detail program studi, daftar dan detail fasilitas, Pusat Bantuan, tautan situs di footer.
- **Fitur admin**: autentikasi Admin, CRUD berita, halaman, program studi, fasilitas, hero slide, testimoni, tautan situs, kategori FAQ, dan FAQ; pengaturan urutan tampil; pengaturan status terbit/aktif; unggah gambar ke Supabase Storage.
- **Modul FAQ**: CRUD kategori dan FAQ, urutan tampil, status terbit, pencarian kata kunci, filter kategori, tampilan accordion dengan Alpine.js, serta aturan penghapusan kategori yang masih berisi FAQ.

### 1.4 Di Luar Ruang Lingkup

Fitur berikut **tidak** termasuk dalam rilis ini:

- Pendaftaran akun, login, atau area pribadi untuk Pengunjung.
- Multi-peran selain Admin (misalnya editor, reviewer, super admin) dan manajemen akun pengguna melalui panel.
- Forum diskusi, tiket bantuan, live chat, atau formulir kontak.
- Pencarian global lintas konten (berita, halaman, program studi, fasilitas) dan pencarian di luar FAQ.
- Komentar, rating, langganan buletin, atau berbagi sosial media bawaan.
- Multi-bahasa dan lokalisasi konten.
- Integrasi sistem akademik, pembayaran, atau pendaftaran mahasiswa.
- Pengelolaan bucket/objek S3 di luar unggah dan hapus media yang terkait konten.
- **Opsional**: dashboard ringkas pada `/admin` setelah login. Jika tidak diimplementasikan, Admin diarahkan ke halaman daftar berita.

### 1.5 Definisi Istilah

| Istilah | Arti |
|---|---|
| Pengunjung | Pengguna tanpa sesi login yang hanya dapat mengakses halaman publik. |
| Admin | Pengguna terdaftar pada `users` dengan `is_admin = true` yang dapat login ke panel admin. |
| Konten terbit | Konten dengan status `published` (berita, halaman, program studi, FAQ). |
| Konten aktif | Konten dengan `is_active = true` (fasilitas, hero slide, testimoni, tautan situs). |
| Urutan tampil | Urutan berdasarkan `sort_order` menaik; bila sama, berdasarkan `id` menaik. |
| Media | Gambar yang diunggah Admin dan disimpan di Supabase Storage. |

### 1.6 Asumsi dan Keputusan

1. Proyek dimulai dari kondisi awal tanpa kode aplikasi, migrasi, atau rute yang sudah ada; seluruh rute dan skema dalam dokumen ini adalah usulan acuan.
2. Akun Admin disimpan di tabel `users` dengan penanda `is_admin`. Tidak ada registrasi publik; akun Admin disiapkan di luar panel melalui seeder/artisan. Nilai kredensial tidak ditulis dalam dokumen ini.
3. Tabel domain hanya 10 tabel wajib. Tabel framework Laravel (misalnya `cache`, `jobs`, `failed_jobs`, dan `sessions` bila dipakai) bukan tabel domain dan tidak dihitung dalam 10 tabel tersebut.
4. Status terbit/aktif disimpan sebagai string (`draft`/`published`) atau boolean (`is_active`), bukan tipe `enum` native database, agar portabel antara MySQL dan PostgreSQL.
5. Keterangan unggah media disimpan sebagai path objek di kolom gambar masing-masing tabel; tidak ada tabel media terpisah.
6. Testimoni dan tautan situs tidak memiliki halaman detail/daftar tersendiri; testimoni tampil di beranda dan tautan situs tampil di footer.
7. Urutan tampil diatur Admin melalui nilai numerik `sort_order` (bilangan bulat 0–9999). Drag-and-drop tidak termasuk versi inti.
8. Aturan hapus kategori FAQ yang masih berisi FAQ adalah **restrict** (tolak penghapusan), bukan cascade atau pemindahan otomatis. Detail ada di Bagian 5.
9. Pencarian FAQ mencakup pertanyaan dan jawaban, tidak membedakan huruf besar/kecil, hanya untuk FAQ berstatus `published`, dan dapat digabung dengan filter kategori. Pencarian bukan full-text search.
10. Accordion FAQ dibangun dengan Alpine.js; setiap item tertutup secara default dan dapat dibuka/tutup secara independen tanpa memuat ulang halaman.
11. Bucket Supabase Storage untuk media bersifat publik-baca; hak tulis hanya digunakan server melalui konfigurasi lingkungan. Dokumen ini tidak memuat nama bucket, kunci, atau kredensial.
12. Filesystem Vercel bersifat sementara/tidak permanen. Semua unggahan wajib melalui disk S3; session dan cache tidak boleh memakai driver `file`.
13. Parameter `kategori` pada Pusat Bantuan yang tidak cocok dengan kategori mana pun tidak menghasilkan error server, melainkan state kosong dengan pesan yang jelas (lihat Bagian 5).
14. Daftar berita publik diurutkan dari `published_at` terbaru; bila sama, dari `id` terbesar.
15. Nama rute, nama kolom, dan nilai validasi dalam dokumen ini adalah acuan default yang dapat disesuaikan pada tahap implementasi tanpa mengubah kebutuhan fungsional.

---

## 2. Peran dan Matriks Hak Akses

### 2.1 Peran

| Peran | Login | Deskripsi |
|---|---|---|
| Pengunjung | Tidak | Hanya dapat melihat halaman publik dan konten berstatus terbit/aktif. Tidak memiliki akses ke rute `/admin/*` (kecuali halaman login). |
| Admin | Ya | Dapat login ke panel admin dan melihat, menambah, mengubah, menghapus, serta mengatur urutan seluruh konten. |

Ketentuan akses:

- Seluruh rute `/admin/*` selain login/logout dilindungi middleware `auth` dan pemeriksaan `is_admin = true`.
- Pengunjung yang belum login dan membuka rute admin diarahkan ke `GET /admin/login`.
- Pengguna terautentikasi dengan `is_admin = false` yang membuka rute admin mendapat HTTP 403.
- Login hanya berhasil untuk akun dengan `is_admin = true`. Kredensial salah atau akun non-admin mendapat pesan gagal yang sama (tidak membocorkan apakah email terdaftar).
- Tidak ada rute publik dengan metode `POST`, `PUT`, `PATCH`, atau `DELETE`.

### 2.2 Matriks Hak Akses per Fitur

Keterangan: ✓ = diizinkan, — = tidak diizinkan.

| Fitur | Pengunjung: Lihat | Pengunjung: Tambah | Pengunjung: Ubah | Pengunjung: Hapus | Admin: Lihat | Admin: Tambah | Admin: Ubah | Admin: Hapus |
|---|---|---|---|---|---|---|---|---|
| Berita (`posts`) | ✓ (hanya `published`) | — | — | — | ✓ (semua status) | ✓ | ✓ | ✓ |
| Halaman (`pages`) | ✓ (hanya `published`) | — | — | — | ✓ (semua status) | ✓ | ✓ | ✓ |
| Program Studi (`study_programs`) | ✓ (hanya `published`) | — | — | — | ✓ (semua status) | ✓ | ✓ | ✓ |
| Fasilitas (`facilities`) | ✓ (hanya `is_active`) | — | — | — | ✓ (semua status) | ✓ | ✓ | ✓ |
| Hero Slide (`hero_slides`) | ✓ (hanya `is_active`, di beranda) | — | — | — | ✓ (semua status) | ✓ | ✓ | ✓ |
| Testimoni (`testimonials`) | ✓ (hanya `is_active`, di beranda) | — | — | — | ✓ (semua status) | ✓ | ✓ | ✓ |
| Tautan Situs (`site_links`) | ✓ (hanya `is_active`, di footer) | — | — | — | ✓ (semua status) | ✓ | ✓ | ✓ |
| Kategori FAQ (`faq_categories`) | ✓ (hanya kategori yang memiliki FAQ terbit) | — | — | — | ✓ | ✓ | ✓ | ✓ (hanya bila tidak berisi FAQ) |
| FAQ (`faqs`) | ✓ (hanya `published`) | — | — | — | ✓ (semua status) | ✓ | ✓ | ✓ |
| Pusat Bantuan (`/bantuan`) | ✓ (pencarian, filter, accordion) | — | — | — | ✓ (pratinjau halaman publik) | — | — | — |
| Media/gambar konten | ✓ (gambar konten terbit/aktif) | — | — | — | ✓ | ✓ (ikut form CRUD) | ✓ (ikut form CRUD) | ✓ (ikut hapus/ganti konten) |

Catatan matriks:

- **Autentikasi Admin** bukan operasi konten. `GET /admin/login` dan `POST /admin/login` dapat diakses tanpa login, tetapi hanya akun `is_admin = true` yang dapat berhasil login. `POST /admin/logout` hanya untuk Admin yang sedang login. Tidak ada Pengunjung yang dapat memperoleh hak tambah/ubah/hapus konten melalui rute autentikasi.
- Hak **Ubah** pada urutan tampil dan status terbit/aktif melekat pada aksi ubah fitur terkait.
- Pengunjung tidak pernah dapat melihat konten `draft`/`is_active = false` melalui rute publik, termasuk melalui pengetahuan URL detail.
- Admin tidak dapat melihat/menambah/mengubah/menghapus akun pengguna melalui panel karena manajemen pengguna berada di luar ruang lingkup.
- Penghapusan kategori FAQ oleh Admin tunduk pada aturan restrict di Bagian 5.6.

---

## 3. Daftar Halaman Publik dan Admin beserta Rute

### 3.1 Rute Publik

Semua rute publik hanya menerima metode `GET`, tidak memerlukan login, dan hanya menampilkan konten terbit/aktif.

| Halaman | Metode | Rute | Nama Rute | Konten yang Ditampilkan |
|---|---|---|---|---|
| Beranda | GET | `/` | `beranda` | Hero slide aktif (urut `sort_order`), testimoni aktif (urut `sort_order`), tautan situs aktif di footer |
| Daftar berita | GET | `/berita` | `berita.index` | Berita `published`, terbaru (`published_at` menurun, lalu `id` menurun) |
| Detail berita | GET | `/berita/{slug}` | `berita.show` | Berita `published` sesuai slug; selain itu 404 |
| Halaman statis | GET | `/halaman/{slug}` | `halaman.show` | Halaman `published` sesuai slug; selain itu 404 |
| Daftar program studi | GET | `/program-studi` | `program-studi.index` | Program studi `published`, urut `sort_order` lalu `id` |
| Detail program studi | GET | `/program-studi/{slug}` | `program-studi.show` | Program studi `published` sesuai slug; selain itu 404 |
| Daftar fasilitas | GET | `/fasilitas` | `fasilitas.index` | Fasilitas `is_active`, urut `sort_order` lalu `id` |
| Detail fasilitas | GET | `/fasilitas/{slug}` | `fasilitas.show` | Fasilitas `is_active` sesuai slug; selain itu 404 |
| Pusat Bantuan | GET | `/bantuan` (query `kategori`, `q`) | `bantuan.index` | Kategori berurutan dan FAQ `published` di dalamnya; filter kategori dan pencarian kata kunci |

### 3.2 Rute Admin

Semua rute admin selain login/logout menggunakan middleware `auth` + pemeriksaan Admin (`is_admin = true`). Aksi CRUD memakai bilangan bulat `{id}` sebagai parameter.

#### 3.2.1 Autentikasi

| Halaman/Aksi | Metode | Rute | Nama Rute | Akses |
|---|---|---|---|---|
| Form login | GET | `/admin/login` | `admin.login` | Tanpa login; Admin yang sudah login diarahkan ke `/admin` (atau daftar berita bila dashboard tidak tersedia) |
| Proses login | POST | `/admin/login` | `admin.login.store` | Tanpa login; hanya akun `is_admin = true` |
| Logout | POST | `/admin/logout` | `admin.logout` | Admin terautentikasi |
| Dashboard ringkas (Opsional) | GET | `/admin` | `admin.dashboard` | Admin; jika tidak dibuat, rute tidak terdaftar dan Admin diarahkan ke `admin.berita.index` |

#### 3.2.2 Pola Rute CRUD Standar

Setiap resource admin memiliki pola rute berikut:

| Aksi | Metode | Pola Rute | Nama Rute | Hak Akses |
|---|---|---|---|---|
| Daftar | GET | `/admin/{resource}` | `admin.{resource}.index` | Admin: Lihat |
| Form tambah | GET | `/admin/{resource}/create` | `admin.{resource}.create` | Admin: Tambah |
| Simpan | POST | `/admin/{resource}` | `admin.{resource}.store` | Admin: Tambah |
| Form ubah | GET | `/admin/{resource}/{id}/edit` | `admin.{resource}.edit` | Admin: Ubah |
| Perbarui | PUT/PATCH | `/admin/{resource}/{id}` | `admin.{resource}.update` | Admin: Ubah |
| Hapus | DELETE | `/admin/{resource}/{id}` | `admin.{resource}.destroy` | Admin: Hapus |

#### 3.2.3 Pemetaan Resource Admin

| Fitur | `{resource}` | Fitur Terkait | Catatan Akses |
|---|---|---|---|
| Berita | `berita` | FR-02 | CRUD penuh oleh Admin |
| Halaman | `halaman` | FR-03 | CRUD penuh oleh Admin |
| Program Studi | `program-studi` | FR-04 | CRUD penuh oleh Admin |
| Fasilitas | `fasilitas` | FR-05 | CRUD penuh oleh Admin |
| Hero Slide | `hero-slide` | FR-06 | CRUD penuh oleh Admin |
| Testimoni | `testimoni` | FR-07 | CRUD penuh oleh Admin |
| Tautan Situs | `site-link` | FR-08 | CRUD penuh oleh Admin |
| Kategori FAQ | `kategori-faq` | FR-09 | Admin: Hapus ditolak bila kategori masih berisi FAQ |
| FAQ | `faq` | FR-10 | CRUD penuh oleh Admin |

Kontrol akses Konsisten dengan Bagian 2: tidak ada resource admin yang dapat diakses Pengunjung, dan tidak ada rute publik untuk aksi tambah/ubah/hapus.

---

## 4. Kebutuhan Fungsional

Setiap kebutuhan fungsional memiliki kriteria selesai yang dapat diuji. Kriteria dianggap lulus bila seluruh butirnya terpenuhi pada pengujian manual atau otomatis.

### FR-01 Autentikasi Admin

**Aktor**: Admin, Pengunjung.

**Deskripsi**: Admin dapat login menggunakan email dan password akun yang terdaftar dengan `is_admin = true`, dan dapat logout. Rute admin tidak dapat diakses tanpa sesi Admin.

**Kriteria Selesai**:
- [ ] Admin dengan kredensial valid dapat login dan diarahkan ke `/admin` (bila dashboard tersedia) atau halaman daftar berita.
- [ ] Email tidak terdaftar, password salah, atau akun dengan `is_admin = false` gagal login dan menerima pesan error generik yang sama; tidak ada sesi login yang dibuat.
- [ ] Setelah login berhasil, ID sesi diperbarui; setelah logout, sesi diinvalidasi dan Pengunjung diarahkan ke halaman publik atau halaman login.
- [ ] Pengunjung tanpa login yang mengakses rute admin (selain `GET/POST /admin/login`) diarahkan ke `GET /admin/login`.
- [ ] Pengguna terautentikasi dengan `is_admin = false` yang mengakses rute admin mendapat HTTP 403.
- [ ] Rate limit login aktif: setelah 5 percobaan gagal dalam 1 menit untuk kombinasi email + IP yang sama, percobaan berikutnya ditolak sementara dengan pesan yang sesuai, dan tidak memeriksa password lagi sampai jendela waktu berakhir.
- [ ] Password tidak pernah ditampilkan kembali pada form atau pesan error, dan tersimpan sebagai hash.
- [ ] Rute `POST /admin/logout` hanya menerima permintaan dari Admin terautentikasi dan memiliki proteksi CSRF.

### FR-02 Manajemen Berita

**Aktor**: Admin.

**Deskripsi**: Admin dapat melihat, menambah, mengubah, dan menghapus berita. Berita memiliki judul, slug unik, ringkasan (opsional), isi, gambar sampul (opsional), status `draft`/`published`, dan `published_at`.

**Kriteria Selesai**:
- [ ] Admin dapat membuat berita berstatus `draft`; berita tersebut tampil di daftar admin, tetapi tidak muncul di `/berita` dan tidak dapat diakses di `/berita/{slug}` (404).
- [ ] Saat status diubah menjadi `published`, `published_at` terisi otomatis bila masih kosong, dan berita langsung dapat diakses di `/berita` serta `/berita/{slug}`.
- [ ] Judul, slug, dan isi wajib diisi; slug harus unik; judul maksimal 255 karakter. Input tidak valid ditolak dengan pesan validasi dan data tidak tersimpan.
- [ ] Menyimpan judul yang sama menghasilkan slug berbeda atau ditolak dengan pesan validasi unik; tidak pernah terjadi error database 500.
- [ ] Mengubah berita memperbarui data dan halaman publik menampilkan perubahan setelah disimpan.
- [ ] Menghapus berita menghapus data dari `posts`; setelah dihapus, `/berita/{slug}` mengembalikan 404.
- [ ] Bila berita memiliki gambar sampul, gambar tersimpan di Supabase Storage sesuai FR-13; mengganti/menghapus berita menangani file lama sesuai FR-13.
- [ ] Daftar berita publik menampilkan hanya berita `published` dengan urutan `published_at` terbaru, lalu `id` terbesar.

### FR-03 Manajemen Halaman

**Aktor**: Admin.

**Deskripsi**: Admin dapat mengelola halaman statis dengan judul, slug unik, isi halaman, `meta_title` (opsional), `meta_description` (opsional), dan status `draft`/`published`.

**Kriteria Selesai**:
- [ ] Admin dapat membuat, mengubah, dan menghapus halaman dengan status `draft` atau `published`.
- [ ] Halaman `draft` tidak dapat diakses di `/halaman/{slug}` (404); halaman `published` dapat diakses dan menampilkan judul, isi, serta meta yang diisi.
- [ ] Judul, slug, dan isi wajib diisi; slug unik; `meta_title` maksimal 255 karakter dan `meta_description` maksimal 500 karakter; pelanggaran ditolak dengan pesan validasi tanpa mengubah data.
- [ ] Halaman yang tidak ada atau tidak terbit mengembalikan HTTP 404 pada `/halaman/{slug}`.
- [ ] Perubahan status dari `published` ke `draft` membuat halaman langsung tidak dapat diakses publik (404).

### FR-04 Manajemen Program Studi

**Aktor**: Admin.

**Deskripsi**: Admin dapat mengelola program studi dengan nama, slug unik, deskripsi, gambar (opsional), status `draft`/`published`, dan `sort_order`.

**Kriteria Selesai**:
- [ ] Admin dapat membuat, mengubah, dan menghapus program studi.
- [ ] Hanya program studi `published` yang tampil di `/program-studi` dan dapat diakses di `/program-studi/{slug}`; yang `draft` menghasilkan 404.
- [ ] Daftar publik diurutkan berdasarkan `sort_order` menaik lalu `id` menaik; mengubah `sort_order` mengubah urutan tampilan.
- [ ] Nama dan slug wajib diisi, slug unik, `sort_order` berupa bilangan bulat 0–9999; input tidak valid ditolak tanpa menyimpan data.
- [ ] Gambar (bila ada) disimpan melalui FR-13 dan ditampilkan pada daftar/detail program studi.

### FR-05 Manajemen Fasilitas

**Aktor**: Admin.

**Deskripsi**: Admin dapat mengelola fasilitas dengan nama, slug unik, deskripsi, gambar (opsional), `sort_order`, dan `is_active`.

**Kriteria Selesai**:
- [ ] Admin dapat membuat, mengubah, dan menghapus fasilitas.
- [ ] Hanya fasilitas `is_active = true` yang tampil di `/fasilitas` dan dapat diakses di `/fasilitas/{slug}`; yang nonaktif menghasilkan 404.
- [ ] Daftar publik diurutkan berdasarkan `sort_order` menaik lalu `id` menaik; mengubah `sort_order` mengubah urutan tampilan.
- [ ] Nama dan slug wajib diisi, slug unik, `sort_order` bilangan bulat 0–9999; input tidak valid ditolak tanpa menyimpan data.
- [ ] Gambar (bila ada) disimpan melalui FR-13 dan ditampilkan pada daftar/detail fasilitas.

### FR-06 Manajemen Hero Slide

**Aktor**: Admin.

**Deskripsi**: Admin dapat mengelola hero slide beranda dengan judul, subjudul (opsional), gambar (wajib), label dan URL tombol CTA (opsional), `sort_order`, dan `is_active`.

**Kriteria Selesai**:
- [ ] Admin dapat membuat, mengubah, dan menghapus hero slide.
- [ ] Beranda hanya menampilkan hero slide `is_active = true`, diurutkan berdasarkan `sort_order` menaik lalu `id` menaik.
- [ ] Judul dan gambar wajib diisi; subjudul maksimal 255 karakter; label CTA maksimal 100 karakter; bila salah satu dari label atau URL CTA diisi, pasangannya wajib diisi dan URL harus valid.
- [ ] Mengubah `is_active` menjadi `false` menyembunyikan slide dari beranda tanpa menghapus data.
- [ ] Gambar tersimpan melalui FR-13; slide tanpa gambar gagal validasi dan tidak tersimpan.

### FR-07 Manajemen Testimoni

**Aktor**: Admin.

**Deskripsi**: Admin dapat mengelola testimoni dengan nama, peran/afiliasi (opsional), kutipan, foto (opsional), `sort_order`, dan `is_active`.

**Kriteria Selesai**:
- [ ] Admin dapat membuat, mengubah, dan menghapus testimoni.
- [ ] Beranda hanya menampilkan testimoni `is_active = true` dengan urutan `sort_order` menaik lalu `id` menaik.
- [ ] Nama dan kutipan wajib diisi; nama maksimal 255 karakter, peran/afiliasi maksimal 255 karakter; `sort_order` bilangan bulat 0–9999.
- [ ] Foto (bila ada) disimpan melalui FR-13 dan ditampilkan di beranda.
- [ ] Menonaktifkan testimoni langsung menyembunyikannya dari beranda.

### FR-08 Manajemen Site Link

**Aktor**: Admin.

**Deskripsi**: Admin dapat mengelola tautan situs yang ditampilkan di footer dengan label, URL, grup (opsional), `sort_order`, dan `is_active`.

**Kriteria Selesai**:
- [ ] Admin dapat membuat, mengubah, dan menghapus tautan situs.
- [ ] Footer hanya menampilkan tautan `is_active = true`, diurutkan berdasarkan `sort_order` menaik lalu `id` menaik (bila grup diisi, tetap dalam urutan tersebut).
- [ ] Label dan URL wajib diisi; label maksimal 255 karakter; URL maksimal 2048 karakter dan harus berupa URL `http://`/`https://` yang valid atau path internal yang diawali satu `/` (bukan `//`).
- [ ] URL dengan skema berbahaya (misalnya `javascript:`) ditolak validasi.
- [ ] Menonaktifkan tautan langsung menyembunyikannya dari footer.

### FR-09 Manajemen Kategori FAQ

**Aktor**: Admin.

**Deskripsi**: Admin dapat mengelola kategori FAQ dengan nama, slug unik, deskripsi (opsional), dan `sort_order`, serta menghapus kategori hanya jika tidak berisi FAQ.

**Kriteria Selesai**:
- [ ] Admin dapat membuat, mengubah, dan menghapus kategori FAQ.
- [ ] Nama dan slug wajib diisi; slug unik; nama maksimal 255 karakter; deskripsi maksimal 500 karakter; `sort_order` bilangan bulat 0–9999. Input tidak valid ditolak tanpa mengubah data.
- [ ] Daftar kategori pada Pusat Bantuan dan daftar admin diurutkan berdasarkan `sort_order` menaik lalu `id` menaik.
- [ ] Penghapusan kategori yang masih memiliki minimal satu FAQ (status `draft` maupun `published`) ditolak tanpa mengubah data apa pun, dengan pesan yang menyebut jumlah FAQ di dalamnya.
- [ ] Penghapusan kategori yang tidak memiliki FAQ berhasil dan kategori hilang dari daftar admin maupun filter publik.
- [ ] Kategori yang tidak memiliki FAQ `published` tidak ditampilkan pada filter kategori publik, tetapi tetap tampil di panel admin.

### FR-10 Manajemen FAQ

**Aktor**: Admin.

**Deskripsi**: Admin dapat mengelola FAQ dengan pertanyaan, jawaban, kategori wajib, `sort_order`, dan status `draft`/`published`.

**Kriteria Selesai**:
- [ ] Admin dapat membuat, mengubah, dan menghapus FAQ; FAQ selalu terhubung ke tepat satu kategori yang ada.
- [ ] Kategori wajib dipilih dan harus ada di `faq_categories`; pertanyaan dan jawaban wajib diisi; pertanyaan maksimal 500 karakter; `sort_order` bilangan bulat 0–9999.
- [ ] FAQ `draft` hanya terlihat di panel admin dan tidak tampil di `/bantuan` (termasuk saat pencarian/filter), tidak ikut dihitung sebagai FAQ terbit, dan tidak muncul pada hasil pratinjau publik oleh Admin.
- [ ] FAQ `published` tampil di bawah kategorinya pada `/bantuan`, diurutkan berdasarkan `sort_order` FAQ menaik lalu `id` menaik.
- [ ] Mengubah status dari `published` ke `draft` langsung menyembunyikan FAQ dari publik.
- [ ] Menghapus FAQ mengizinkan penghapusan baik untuk status `draft` maupun `published`; setelah dihapus FAQ tidak tampil di admin maupun publik.
- [ ] Perubahan kategori FAQ memindahkan FAQ ke bawah kategori baru pada tampilan publik tanpa mengubah `id`.

### FR-11 Halaman Publik Konten

**Aktor**: Pengunjung.

**Deskripsi**: Seluruh halaman publik menampilkan konten sesuai status terbit/aktif dengan urutan yang konsisten dan penanganan konten tidak ditemukan yang benar.

**Kriteria Selesai**:
- [ ] `GET /` mengembalikan HTTP 200 dan menampilkan hero slide aktif, testimoni aktif, serta tautan situs aktif di footer sesuai urutan tampil; konten nonaktif tidak muncul di HTML.
- [ ] `GET /berita` hanya menampilkan berita `published`; `GET /berita/{slug}` mengembalikan 200 untuk berita terbit dan 404 untuk berita `draft`, tidak dikenal, atau sudah dihapus.
- [ ] `GET /halaman/{slug}`, `GET /program-studi/{slug}`, dan `GET /fasilitas/{slug}` berperilaku sama: 200 hanya untuk konten terbit/aktif, 404 untuk konten draf/nonaktif/tidak dikenal.
- [ ] `GET /program-studi` dan `GET /fasilitas` hanya menampilkan konten terbit/aktif dengan urutan `sort_order` lalu `id`.
- [ ] Semua halaman publik dapat diakses tanpa login dan tidak menampilkan tautan aksi admin kepada Pengunjung (tautan panel admin hanya relevan setelah Admin login atau tidak ditampilkan di area publik).
- [ ] Konten yang dirender aman: teks dari input Admin ditampilkan sebagai teks (di-escape), bukan HTML mentah yang dieksekusi.
- [ ] Bila tidak ada konten terbit/aktif pada suatu daftar, halaman tetap 200 dan menampilkan state kosong yang jelas.

### FR-12 Pusat Bantuan Publik

**Aktor**: Pengunjung.

**Deskripsi**: Halaman `/bantuan` menampilkan FAQ terbit yang dikelompokkan per kategori, mendukung filter kategori, pencarian kata kunci, dan accordion Alpine.js.

**Kriteria Selesai**:
- [ ] Tanpa parameter, `/bantuan` menampilkan seluruh kategori yang memiliki FAQ `published` sesuai urutan kategori, dengan FAQ terbit di dalamnya sesuai urutan FAQ; FAQ `draft` dan kategori tanpa FAQ terbit tidak muncul.
- [ ] `GET /bantuan?kategori={slug}` hanya menampilkan FAQ terbit pada kategori tersebut beserta informasi kategori yang aktif.
- [ ] `GET /bantuan?q={kata_kunci}` menampilkan FAQ terbit yang pertanyaan atau jawabannya cocok dengan kata kunci (case-insensitive, pencocokan sebagian).
- [ ] `GET /bantuan?kategori={slug}&q={kata_kunci}` menerapkan filter kategori **dan** pencarian sekaligus.
- [ ] Kata kunci kosong/spasi saja diperlakukan sebagai tanpa pencarian; kata kunci hanya spasi tidak menghasilkan error.
- [ ] Kategori yang tidak dikenal atau pencarian tanpa hasil menampilkan state kosong yang jelas beserta tautan untuk mereset filter (HTTP 200, tanpa error server).
- [ ] Setiap FAQ dirender sebagai item accordion Alpine.js: tertutup secara default, dapat dibuka/tutup dengan klik atau keyboard tanpa memuat ulang halaman, dan beberapa item dapat dibuka bersamaan secara independen.
- [ ] Parameter `kategori` dan `q` yang aktif tetap dipertahankan pada URL dan pada input filter setelah halaman dimuat ulang.

### FR-13 Penyimpanan Media

**Aktor**: Admin.

**Deskripsi**: Semua gambar yang diunggah melalui form admin disimpan di Supabase Storage melalui driver S3 Laravel; database hanya menyimpan path objek.

**Kriteria Selesai**:
- [ ] Unggah gambar yang valid (JPG/JPEG/PNG/WebP, ukuran maksimal 2 MB) berhasil disimpan ke disk S3; kolom gambar pada database berisi path objek, bukan file lokal atau data base64.
- [ ] File dengan tipe tidak diizinkan (termasuk SVG), ekstensi tidak sesuai isi (MIME tidak valid), atau ukuran lebih dari 2 MB ditolak validasi; tidak ada record baru yang tersimpan.
- [ ] Nama file yang disimpan di S3 diacak dan mempertahankan ekstensi yang sesuai; nama file asli dari pengguna tidak dipakai sebagai path.
- [ ] Mengganti gambar pada konten menghapus objek lama di S3 setelah konten berhasil diperbarui dan menyimpan path baru.
- [ ] Menghapus konten yang memiliki gambar menghapus objek terkait di S3 setelah penghapusan record berhasil.
- [ ] Bila unggah ke S3 gagal, form menampilkan pesan error dan tidak ada perubahan data/objek lama yang rusak.
- [ ] Tidak ada file unggahan yang bergantung pada filesystem lokal server Vercel; URL publik gambar dapat diakses setelah redeploy.
- [ ] **Opsional**: pembersihan berkala objek yatim di S3 yang tidak lagi direferensikan konten.

---

## 5. Modul FAQ (Pusat Bantuan)

### 5.1 Cakupan Modul

Modul FAQ terdiri atas:

- Manajemen kategori FAQ oleh Admin (FR-09).
- Manajemen FAQ oleh Admin (FR-10).
- Halaman publik Pusat Bantuan di `/bantuan` (FR-12).

### 5.2 CRUD Kategori dan FAQ

- **Kategori**: nama (wajib, maks. 255), slug (wajib, unik, maks. 255), deskripsi (opsional, maks. 500), `sort_order` (bilangan bulat 0–9999, default 0).
- **FAQ**: kategori (wajib, harus ada), pertanyaan (wajib, maks. 500), jawaban (wajib, teks panjang), `sort_order` (bilangan bulat 0–9999, default 0), status (wajib, `draft` atau `published`, default `draft`).
- Form tambah dan ubah menampilkan pesan validasi per kolom. Semua aturan validasi ditegakkan di server.
- Tidak ada tabel/entitas tag, lampiran, atau umpan balik FAQ.

### 5.3 Urutan Tampil

- Kategori diurutkan berdasarkan `sort_order` menaik; bila sama, `id` menaik.
- FAQ di dalam kategori diurutkan berdasarkan `sort_order` menaik; bila sama, `id` menaik.
- Admin mengatur urutan melalui input angka `sort_order`. Tidak ada drag-and-drop pada versi inti.
- Kategori yang tidak memiliki FAQ `published` tidak ditampilkan di halaman publik.

### 5.4 Status Terbit

- FAQ dengan status `draft` hanya dapat dilihat Admin.
- FAQ `draft` tidak muncul di daftar publik, hasil pencarian, filter kategori, maupun hitungan FAQ terbit.
- Mengubah status FAQ dari `draft` ke `published` langsung menampilkannya di `/bantuan`; sebaliknya, mengubah `published` ke `draft` langsung menyembunyikannya.
- Tidak ada status tambahan (arsip, terjadwal, atau dihapus lunak) pada versi ini.

### 5.5 Pencarian Kata Kunci dan Filter Kategori

- **Filter kategori**: query `kategori={slug}`. Hanya FAQ `published` pada kategori tersebut yang ditampilkan.
- **Pencarian**: query `q={kata_kunci}`. Kata kunci di-trim; bila kosong, filter pencarian tidak diterapkan. Pencocokan dilakukan secara case-insensitive dengan pencocokan sebagian pada kolom `question` **atau** `answer`.
- **Kombinasi**: bila `kategori` dan `q` keduanya aktif, hasil harus memenuhi kedua kondisi (AND).
- **Portabilitas query**: pencarian memakai ekspresi `LOWER(kolom) LIKE ?` dengan wildcard yang sesuai, bukan `ILIKE` (khusus PostgreSQL) atau fungsi khusus MySQL. Karakter wildcard dari pengguna di-escape agar dicari secara harfiah.
- **Kategori tidak dikenal**: bila slug tidak ditemukan, halaman mengembalikan HTTP 200 dengan daftar kosong dan pesan "Kategori tidak ditemukan", serta tautan reset filter. Tidak ada error 500.
- **Tanpa hasil**: bila kombinasi filter/pencarian tidak menemukan FAQ terbit, tampilkan pesan "FAQ tidak ditemukan" dan tautan untuk mereset filter tanpa mengubah parameter secara paksa.
- **Urutan hasil**: tetap mengikuti urutan kategori lalu urutan FAQ; hasil dikelompokkan per kategori.
- **Keamanan**: parameter `q` tidak pernah dieksekusi sebagai SQL atau HTML; dirender sebagai teks yang di-escape dan dipertahankan pada nilai input pencarian.

### 5.6 Aturan Penghapusan Kategori yang Masih Berisi FAQ

**Keputusan**: penghapusan kategori **ditolak (restrict)** selama masih ada minimal satu FAQ di dalamnya, tanpa memandang status FAQ (`draft` atau `published`).

Aturan rinci:

1. Saat Admin mengirim aksi hapus untuk sebuah kategori, sistem menghitung jumlah FAQ dengan `faq_category_id` kategori tersebut.
2. Jika jumlahnya lebih dari 0, penghapusan dibatalkan. Data kategori dan seluruh FAQ tidak berubah. Sistem menampilkan pesan error yang menyebutkan jumlah FAQ, misalnya: "Kategori tidak dapat dihapus karena masih memiliki {N} FAQ. Pindahkan atau hapus FAQ tersebut terlebih dahulu." Untuk request web, Admin dikembalikan ke halaman daftar kategori dengan pesan error; untuk request yang mengharapkan JSON, respons HTTP 422.
3. Jika jumlahnya 0, kategori dihapus dan Admin mendapat pesan sukses.
4. Tidak ada cascade delete, tidak ada penghapusan otomatis FAQ, dan tidak ada pemindahan FAQ ke kategori lain secara otomatis.
5. Admin dapat menyelesaikan kondisi ini dengan memindahkan FAQ ke kategori lain melalui form ubah FAQ atau menghapus FAQ tersebut, lalu menghapus kategori kembali.
6. Aturan juga ditegakkan pada level database melalui foreign key `faqs.faq_category_id → faq_categories.id` dengan perilaku `ON DELETE RESTRICT`.

### 5.7 Tampilan Accordion (Alpine.js)

- Setiap FAQ ditampilkan sebagai item accordion dengan tombol pertanyaan dan panel jawaban.
- State awal semua item tertutup.
- Klik/tap pada pertanyaan membuka atau menutup jawaban item tersebut; item lain tidak terpengaruh (bukan mode "hanya satu terbuka" pada versi inti).
- Toggle berjalan di sisi klien tanpa memuat ulang halaman.
- Tombol pertanyaan dapat difokuskan dan dioperasikan dengan keyboard (Enter/Space) karena berupa elemen `button`; atribut `aria-expanded` mencerminkan state buka/tutup dan `aria-controls` menunjuk ke panel jawaban.
- Jawaban tetap tersedia di DOM agar dapat ditampilkan oleh Alpine.js dan diindeks; saat tertutup, panel disembunyikan secara visual dan dari pembaca layar sejalan dengan atribut `aria-hidden`/state Alpine yang dipakai.
- Bila JavaScript gagal dimuat, halaman tidak boleh menampilkan error server; **Opsional**: sediakan fallback agar jawaban tetap dapat dibaca tanpa JavaScript.

### 5.8 Skenario Uji Minimum Modul FAQ

| Skenario | Langkah Singkat | Hasil yang Diharapkan |
|---|---|---|
| Tambah kategori | Admin menyimpan kategori valid | Kategori tersimpan dan tampil sesuai urutan |
| Hapus kategori kosong | Admin menghapus kategori tanpa FAQ | Kategori terhapus |
| Hapus kategori berisi FAQ | Admin menghapus kategori dengan FAQ `draft`/`published` | Ditolak, muncul pesan jumlah FAQ, data tidak berubah |
| Pindahkan FAQ lalu hapus | Pindahkan semua FAQ ke kategori lain, lalu hapus kategori lama | Penghapusan berhasil |
| FAQ draft | Admin membuat FAQ `draft` | Tidak tampil di `/bantuan`, pencarian, dan filter |
| Urutan FAQ | Ubah `sort_order` dua FAQ | Urutan publik berubah sesuai nilai |
| Pencarian | Cari kata yang ada di pertanyaan atau jawaban | Hanya FAQ terbit yang cocok yang tampil |
| Filter + pencarian | Pilih kategori dan isi kata kunci | Hanya FAQ kategori itu yang cocok |
| Accordion | Klik pertanyaan, buka item lain | Item pertama terbuka/tertutup; item lain independen; tanpa reload |
| Tanpa hasil | Cari teks yang tidak ada | State kosong dan tautan reset tampil |

---

## 6. Rancangan Data

### 6.1 Konvensi

- Semua tabel memakai primary key `id` bertipe `bigint` auto-increment (`$table->id()`).
- Semua tabel domain memiliki `created_at` dan `updated_at` nullable (`timestamps`).
- Tipe ditulis dengan tipe Schema Builder Laravel agar portabel antara MySQL dan PostgreSQL: `string` → `VARCHAR`, `text`/`longText` → `TEXT`, `boolean` → `BOOLEAN`, `integer` → `INTEGER`, `timestamp` → `TIMESTAMP`.
- Nilai status/tipe enumeratif disimpan sebagai `string` dengan validasi aplikasi; tidak memakai `enum` native database.
- Nama kolom menghindari kata kunci SQL (misalnya memakai `group_name`, bukan `group`).
- Semua foreign key memakai `ON UPDATE CASCADE` dan `ON DELETE RESTRICT` (kecuali disebutkan lain).
- Path media disimpan sebagai `VARCHAR(2048)` berisi path objek di Supabase Storage, bukan URL bertoken atau data biner.
- Tabel framework Laravel (misalnya `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, dan `sessions` bila driver session database digunakan) bukan bagian dari 10 tabel domain wajib dan diatur pada tahap implementasi.

### 6.2 Daftar 10 Tabel Wajib

| No | Tabel | Fungsi |
|---|---|---|
| 1 | `users` | Akun Admin dan penanda hak akses |
| 2 | `posts` | Berita |
| 3 | `pages` | Halaman statis |
| 4 | `study_programs` | Program studi |
| 5 | `facilities` | Fasilitas |
| 6 | `hero_slides` | Hero slide beranda |
| 7 | `testimonials` | Testimoni |
| 8 | `site_links` | Tautan situs (footer) |
| 9 | `faq_categories` | Kategori FAQ |
| 10 | `faqs` | Butir FAQ |

### 6.3 `users`

| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `name` | string(255) | wajib | Nama Admin |
| `email` | string(255) | wajib, unik | Disimpan huruf kecil; dipakai untuk login |
| `password` | string(255) | wajib | Hash password |
| `is_admin` | boolean | wajib, default `false` | Hanya `true` yang dapat login ke panel |
| `remember_token` | string(100) | nullable | Token "remember me" bawaan Laravel |
| `created_at`, `updated_at` | timestamp | nullable | |

Index: unik pada `email`.

### 6.4 `posts`

| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `user_id` | bigint | wajib, FK → `users.id`, ON DELETE RESTRICT | Penulis/pembuat berita |
| `title` | string(255) | wajib | Judul berita |
| `slug` | string(255) | wajib, unik | Dipakai di `/berita/{slug}` |
| `excerpt` | text | nullable | Ringkasan |
| `body` | longText | wajib | Isi berita |
| `cover_image` | string(2048) | nullable | Path gambar sampul di S3 |
| `status` | string(20) | wajib, default `draft`, nilai `draft`/`published` | Status terbit |
| `published_at` | timestamp | nullable | Diisi saat terbit bila kosong |
| `created_at`, `updated_at` | timestamp | nullable | |

Index: unik `slug`; index `(status, published_at)`; index `user_id`.

### 6.5 `pages`

| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `title` | string(255) | wajib | Judul halaman |
| `slug` | string(255) | wajib, unik | Dipakai di `/halaman/{slug}` |
| `body` | longText | wajib | Isi halaman |
| `meta_title` | string(255) | nullable | Judul meta/SEO |
| `meta_description` | string(500) | nullable | Deskripsi meta/SEO |
| `status` | string(20) | wajib, default `draft`, nilai `draft`/`published` | Status terbit |
| `created_at`, `updated_at` | timestamp | nullable | |

Index: unik `slug`; index `status`.

### 6.6 `study_programs`

| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `name` | string(255) | wajib | Nama program studi |
| `slug` | string(255) | wajib, unik | Dipakai di `/program-studi/{slug}` |
| `description` | longText | wajib | Deskripsi program studi |
| `image` | string(2048) | nullable | Path gambar di S3 |
| `status` | string(20) | wajib, default `draft`, nilai `draft`/`published` | Status terbit |
| `sort_order` | integer | wajib, default 0, rentang 0–9999 | Urutan tampil |
| `created_at`, `updated_at` | timestamp | nullable | |

Index: unik `slug`; index `(status, sort_order)`.

### 6.7 `facilities`

| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `name` | string(255) | wajib | Nama fasilitas |
| `slug` | string(255) | wajib, unik | Dipakai di `/fasilitas/{slug}` |
| `description` | longText | wajib | Deskripsi fasilitas |
| `image` | string(2048) | nullable | Path gambar di S3 |
| `sort_order` | integer | wajib, default 0, rentang 0–9999 | Urutan tampil |
| `is_active` | boolean | wajib, default `true` | Status aktif |
| `created_at`, `updated_at` | timestamp | nullable | |

Index: unik `slug`; index `(is_active, sort_order)`.

### 6.8 `hero_slides`

| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `title` | string(255) | wajib | Judul slide |
| `subtitle` | string(255) | nullable | Subjudul |
| `image` | string(2048) | wajib | Path gambar slide di S3 |
| `cta_label` | string(100) | nullable | Teks tombol CTA; wajib berpasangan dengan `cta_url` |
| `cta_url` | string(2048) | nullable | URL tombol CTA; wajib valid bila diisi |
| `sort_order` | integer | wajib, default 0, rentang 0–9999 | Urutan tampil |
| `is_active` | boolean | wajib, default `true` | Status aktif |
| `created_at`, `updated_at` | timestamp | nullable | |

Index: `(is_active, sort_order)`.

### 6.9 `testimonials`

| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `name` | string(255) | wajib | Nama pemberi testimoni |
| `role_affiliation` | string(255) | nullable | Peran/afiliasi |
| `quote` | text | wajib | Isi testimoni |
| `photo` | string(2048) | nullable | Path foto di S3 |
| `sort_order` | integer | wajib, default 0, rentang 0–9999 | Urutan tampil |
| `is_active` | boolean | wajib, default `true` | Status aktif |
| `created_at`, `updated_at` | timestamp | nullable | |

Index: `(is_active, sort_order)`.

### 6.10 `site_links`

| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `label` | string(255) | wajib | Teks tautan |
| `url` | string(2048) | wajib | URL `http://`/`https://` valid atau path internal yang diawali satu `/` (bukan `//`) |
| `group_name` | string(100) | nullable | Pengelompokan tampilan (opsional) |
| `sort_order` | integer | wajib, default 0, rentang 0–9999 | Urutan tampil |
| `is_active` | boolean | wajib, default `true` | Status aktif |
| `created_at`, `updated_at` | timestamp | nullable | |

Index: `(is_active, sort_order)`.

### 6.11 `faq_categories`

| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `name` | string(255) | wajib | Nama kategori |
| `slug` | string(255) | wajib, unik | Dipakai di query `?kategori={slug}` |
| `description` | string(500) | nullable | Deskripsi singkat kategori |
| `sort_order` | integer | wajib, default 0, rentang 0–9999 | Urutan tampil |
| `created_at`, `updated_at` | timestamp | nullable | |

Index: unik `slug`; index `sort_order`.

### 6.12 `faqs`

| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `faq_category_id` | bigint | wajib, FK → `faq_categories.id`, ON DELETE RESTRICT | Kategori FAQ |
| `question` | string(500) | wajib | Pertanyaan |
| `answer` | longText | wajib | Jawaban |
| `sort_order` | integer | wajib, default 0, rentang 0–9999 | Urutan dalam kategori |
| `status` | string(20) | wajib, default `draft`, nilai `draft`/`published` | Status terbit |
| `created_at`, `updated_at` | timestamp | nullable | |

Index: `(faq_category_id, status, sort_order)`; index `status`.

Catatan pencarian: pencarian `LOWER(question) LIKE ? OR LOWER(answer) LIKE ?` tidak memakai index B-tree biasa; volume FAQ diperkirakan kecil sehingga pemindaian terfilter `status = 'published'` dan `faq_category_id` tetap dapat diterima. Full-text search tidak termasuk ruang lingkup.

### 6.13 Relasi Antar Tabel

```text
users (1) ──────< (N) posts
faq_categories (1) ──────< (N) faqs
```

- `posts.user_id` → `users.id` (many-to-one, restrict): setiap berita memiliki satu pembuat; satu Admin dapat memiliki banyak berita.
- `faqs.faq_category_id` → `faq_categories.id` (many-to-one, restrict): setiap FAQ wajib memiliki satu kategori; satu kategori dapat memiliki banyak FAQ.
- Tabel `pages`, `study_programs`, `facilities`, `hero_slides`, `testimonials`, dan `site_links` berdiri sendiri tanpa relasi foreign key pada versi ini.
- Penghapusan user yang masih memiliki berita ditolak oleh database (restrict). Tidak ada fitur hapus user di panel.

---

## 7. Kebutuhan Nonfungsional

### 7.1 Responsif dan Tampilan

- Seluruh halaman publik dan admin responsif dengan pendekatan mobile-first menggunakan Tailwind CSS.
- Tidak ada horizontal scroll yang tidak disengaja pada lebar viewport 360 px, 768 px, dan 1280 px untuk halaman publik utama dan daftar/form admin.
- Tabel atau daftar admin yang lebar dapat disesuaikan (misalnya dibungkus container scroll horizontal) tanpa merusak navigasi.
- Tampilan accordion FAQ berfungsi baik pada perangkat sentuh maupun keyboard.

### 7.2 Validasi

- Semua input diverifikasi di server menggunakan validasi Laravel sebelum menyentuh database atau S3.
- Aturan validasi mencakup: kolom wajib, panjang maksimal, slug unik, status/boolean valid, `sort_order` bilangan bulat 0–9999, keberadaan foreign key kategori, format URL, tipe dan ukuran gambar (JPG/JPEG/PNG/WebP, maks. 2 MB).
- Input tidak valid tidak mengubah database/objek storage dan menghasilkan pesan error berbahasa Indonesia yang jelas per kolom.
- Validasi sisi klien (Alpine.js/HTML) hanya pelengkap; melewati validasi klien tetap tidak dapat menyimpan data tidak valid.

### 7.3 Keamanan

- Password di-hash dengan algoritma kuat bawaan Laravel (bcrypt/argon2); tidak pernah disimpan atau ditampilkan sebagai teks biasa.
- Semua form dan aksi tulis admin wajib memiliki proteksi CSRF.
- Semua rute admin dilindungi autentikasi dan pemeriksaan `is_admin = true` di server, bukan hanya dengan menyembunyikan tautan di UI.
- Login dilindungi rate limit (5 percobaan gagal per menit per kombinasi email + IP); pesan gagal login generik.
- Sesi diperbarui saat login dan diinvalidasi saat logout; cookie sesi memakai atribut aman (`HttpOnly`, `SameSite=Lax`, dan `Secure` di produksi HTTPS).
- Semua output teks pengguna/Admin di-escape melalui mekanisme Blade; tidak ada HTML mentah dari input yang dirender tanpa sanitasi.
- Unggahan dibatasi tipe dan ukuran (JPG/JPEG/PNG/WebP, maks. 2 MB), SVG ditolak, nama file diacak, validasi MIME dilakukan di server.
- URL pada tautan situs dan CTA hero divalidasi sehingga skema berbahaya seperti `javascript:` ditolak.
- Tidak ada kredensial, kunci API, atau secret di repositori maupun dokumen ini. Konfigurasi sensitif hanya melalui variabel lingkungan di platform deployment.
- Pesan error produksi tidak menampilkan stack trace, query SQL, atau path internal.

### 7.4 Kompatibilitas MySQL dan PostgreSQL

- Skema dibuat melalui migrasi Laravel Schema Builder dan harus berhasil `migrate` serta `rollback` pada MySQL lokal dan PostgreSQL (Supabase).
- Tidak memakai tipe `enum` native, kolom `SET`, `JSON` untuk data inti, atau fungsi khusus MySQL/PostgreSQL dalam query aplikasi.
- Pencarian FAQ memakai `LOWER(...) LIKE ...` yang berlaku di kedua database, bukan `ILIKE` atau operator khusus MySQL.
- Boolean ditangani melalui casting Eloquent; timestamp dan foreign key konsisten di kedua database.
- Email dinormalisasi menjadi huruf kecil di aplikasi sebelum disimpan/dicocokkan untuk menghindari perbedaan perilaku collation.
- Pengujian minimal: seluruh alur CRUD dan pencarian/filter FAQ dijalankan pada MySQL dan PostgreSQL, dengan hasil perilaku yang sama.

### 7.5 Vercel, FrankenPHP, dan Penyimpanan Media

- Aplikasi dijalankan di Vercel dengan runtime FrankenPHP; aset dibangun melalui pipeline build standar (Tailwind CSS/Vite) dan tidak bergantung pada penulisan file saat request berjalan.
- Filesystem Vercel tidak permanen; semua media yang diunggah disimpan ke Supabase Storage melalui driver S3 Laravel. Path S3 dan kredensial dikonfigurasi via variabel lingkungan.
- Data API Supabase nonaktif: aplikasi terhubung ke PostgreSQL melalui koneksi database standar Laravel, sedangkan Storage diakses melalui endpoint S3-compatible.
- Tidak ada fitur yang bergantung pada file tersimpan lokal di server (misalnya unggahan ke `public/` atau `storage/app/public`).
- Driver session dan cache tidak boleh `file`. Session menggunakan cookie atau database; cache/rate limiter menggunakan driver persisten non-file (misalnya database) agar rate limit login bekerja konsisten lintas instance serverless.
- Setelah redeploy, seluruh gambar tetap dapat diakses dan data tetap utuh.
- File sementara build/log tidak menjadi dependensi runtime.

### 7.6 Kinerja

- Query daftar publik dan admin memuat relasi yang diperlukan secara eager loading (menghindari N+1), terutama kategori dengan FAQ.
- Kolom yang dipakai untuk filter dan pengurutan (status, `is_active`, `sort_order`, `faq_category_id`, `published_at`, slug) terindeks sesuai Bagian 6.
- Halaman publik utama ditargetkan dapat dimuat wajar pada koneksi seluler (tidak memuat aset berukuran berlebihan); gambar yang ditampilkan menggunakan ukuran file yang wajar sesuai batas unggah 2 MB.
- Tidak ada persyaratan angka throughput spesifik pada versi ini.

### 7.7 Aksesibilitas, SEO, dan Kompatibilitas Browser

- Struktur heading semantik (`h1`–`h3`) dan teks alternatif (`alt`) pada gambar konten yang bermakna.
- Accordion FAQ menggunakan tombol yang dapat difokuskan, `aria-expanded`, dan `aria-controls`.
- Halaman detail berita/halaman menggunakan `meta_title`/`meta_description` bila tersedia; halaman Pusat Bantuan memiliki judul dan deskripsi yang jelas.
- Konten yang tidak ditemukan/tidak terbit mengembalikan status HTTP 404 yang benar.
- Didukung pada dua versi terbaru Chrome, Edge, Firefox, dan Safari (desktop dan seluler).

### 7.8 Pemeliharaan

- Penamaan rute, controller, model, dan tabel konsisten dengan dokumen ini.
- Kode tidak berisi data contoh yang berisi kredensial; seeder Admin membaca kredensial dari konfigurasi lingkungan dan tidak menuliskannya di source control.
- Seluruh perubahan skema dilakukan melalui migrasi baru; tidak ada perubahan manual langsung pada database produksi.

---

## 8. Definition of Done Keseluruhan

Rilis dinyatakan selesai apabila seluruh butir berikut terpenuhi dan dapat dibuktikan:

### 8.1 Data dan Migrasi

- [ ] Kesepuluh tabel wajib (`users`, `posts`, `pages`, `study_programs`, `facilities`, `hero_slides`, `testimonials`, `site_links`, `faq_categories`, `faqs`) dibuat melalui migrasi dengan kolom, tipe, constraint, unique, index, dan foreign key sesuai Bagian 6.
- [ ] Migrasi berhasil dijalankan, di-rollback, dan dijalankan ulang pada MySQL lokal dan PostgreSQL Supabase.
- [ ] Foreign key `faqs.faq_category_id` berperilaku restrict saat penghapusan kategori.

### 8.2 Kebutuhan Fungsional

- [ ] FR-01 sampai dengan FR-13 terimplementasi dan seluruh kriteria selesainya lulus pengujian.
- [ ] Modul FAQ memenuhi seluruh skenario uji minimum pada Bagian 5.8.
- [ ] Tidak ada fitur di luar ruang lingkup yang ditambahkan tanpa ditandai **Opsional** pada dokumen ini.

### 8.3 Rute dan Hak Akses

- [ ] Seluruh rute publik pada Bagian 3.1 hanya menerima `GET` dan hanya menampilkan konten terbit/aktif.
- [ ] Seluruh rute admin pada Bagian 3.2 terdaftar sesuai pola, dan tidak dapat diakses tanpa login Admin.
- [ ] Pengunjung yang mengakses rute admin diarahkan ke halaman login; pengguna non-admin mendapat HTTP 403.
- [ ] Matriks hak akses Bagian 2 terbukti pada pengujian: Pengunjung hanya dapat melihat konten publik terbit/aktif; Admin dapat melihat, menambah, mengubah, dan menghapus seluruh fitur sesuai matriks.
- [ ] Penghapusan kategori FAQ oleh Admin ditolak bila masih berisi FAQ dan berhasil bila kosong.

### 8.4 Media, Keamanan, dan Nonfungsional

- [ ] Semua unggahan gambar tersimpan di Supabase Storage (S3), bukan di filesystem Vercel; gambar tetap tampil setelah redeploy.
- [ ] Validasi server, proteksi CSRF, hashing password, rate limit login, escaping output, dan validasi unggahan terbukti bekerja.
- [ ] Session dan cache tidak memakai driver `file`.
- [ ] Tidak ada kredensial, secret, atau data sensitif di dalam repositori maupun dokumen ini.
- [ ] Halaman publik dan admin lolos pemeriksaan responsif pada 360 px, 768 px, dan 1280 px serta pemeriksaan aksesibilitas dasar accordion.
- [ ] Pencarian dan filter FAQ berperilaku identik di MySQL dan PostgreSQL.

### 8.5 Deployment

- [ ] Aplikasi berhasil di-build dan berjalan di Vercel dengan runtime FrankenPHP.
- [ ] Konfigurasi lingkungan untuk database, session/cache, S3, dan aplikasi hanya berasal dari variabel lingkungan deployment.
- [ ] Mode produksi menampilkan halaman error yang aman tanpa stack trace dan aset termuat dengan benar.
