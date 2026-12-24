# AGENTS.md

## Ringkasan Proyek

**Portal Web Universitas Jarak Jauh** adalah situs informasi publik yang dikelola Admin melalui panel terproteksi. Pengunjung dapat membaca informasi tanpa login, termasuk **Pusat Bantuan** berisi FAQ berkategori dengan pencarian, filter kategori, dan accordion. Seluruh konten hanya dapat dikelola oleh Admin yang berhasil login.

| Aspek | Ketentuan |
|---|---|
| Stack | Laravel 13, Blade, Tailwind CSS, Alpine.js |
| Database | MySQL (lokal), PostgreSQL 15+ / Supabase (produksi) |
| Media | Supabase Storage melalui API S3 (Data API Supabase nonaktif) |
| Deployment | Vercel dengan runtime FrankenPHP |
| Tabel domain | 10 tabel: `users`, `posts`, `pages`, `study_programs`, `facilities`, `hero_slides`, `testimonials`, `site_links`, `faq_categories`, `faqs` |
| Peran | Pengunjung (tanpa login) dan Admin (`is_admin = true`) |

Fitur di luar ruang lingkup tidak boleh ditambahkan, antara lain akun/login pengunjung, multi-peran, forum/tiket/live chat/formulir kontak, pencarian global, komentar/rating/berbagi sosial, multi-bahasa, integrasi akademik/pembayaran, dan pengelolaan pengguna dari panel.

## Acuan Utama

- **`docs/PRD.md` adalah acuan utama** untuk rute, nama route, skema data, hak akses, aturan validasi, kebutuhan fungsional, dan kriteria selesai.
- Jika instruksi lain bertentangan dengan PRD, ikuti PRD dan catat perbedaannya sebelum mengerjakan.
- Jangan mengarang fitur, kolom, rute, atau perilaku yang tidak ada di PRD.
- Fitur yang ditandai **Opsional** di PRD (misalnya dashboard `/admin` dan pembersihan objek yatim) hanya dikerjakan bila diminta atau disetujui secara eksplisit.

## Aturan Kerja

1. **Satu tahap per prompt.** Kerjakan hanya tahap yang diminta; jangan menyambung ke tahap berikutnya.
2. **Rencana dulu.** Sebelum mengubah file, tampilkan rencana singkat perubahan dan tunggu persetujuan pengguna.
3. **Jangan menambah fitur di luar PRD.** Termasuk tidak menambah kolom, halaman, aksi, filter, atau dependensi yang tidak diperlukan tahap tersebut.
4. **Jangan instalasi atau menulis kode** sebelum tahap yang memintanya disetujui.
5. **Lingkup file dijaga.** Hanya ubah file yang relevan dengan tahap yang disetujui.
6. **Bahasa Indonesia** untuk teks antarmuka, pesan validasi, dan pesan kesalahan yang dilihat pengguna.
7. Jika menemukan masalah atau ketidakjelasan, laporkan dan usulkan pilihan; jangan diam-diam menyimpang dari PRD.

## Konvensi Laravel

- Ikuti nama rute, resource, model, tabel, dan kolom pada PRD (contoh: `admin.berita.index`, `admin.program-studi.index`, `admin.kategori-faq.index`, `admin.faq.index`, `bantuan.index`).
- Gunakan controller yang ringkas, Form Request untuk validasi, dan Eloquent dengan relasi serta casting yang tepat.
- Status disimpan sebagai string `draft`/`published`; status aktif memakai boolean `is_active` dengan casting Eloquent.
- Semua perubahan skema melalui migrasi baru menggunakan Schema Builder. Jangan mengubah database produksi secara manual.
- Konfigurasi sensitif dan spesifik environment hanya melalui `config()` yang membaca environment variable; jangan memanggil `env()` di luar folder `config`.
- Semua media diunggah melalui disk S3 Laravel (Supabase Storage); database hanya menyimpan path objek.
- Session dan cache tidak boleh memakai driver `file`.
- Urutan tampil: `sort_order` menaik, lalu `id` menaik. Berita publik: `published_at` menurun, lalu `id` menurun.

## Konvensi Blade

- Gunakan layout dan komponen Blade bersama untuk halaman publik dan admin.
- Escape seluruh output teks pengguna/Admin dengan `{{ ... }}`; jangan merender HTML mentah dari input tanpa sanitasi.
- Semua form dan aksi tulis wajib memakai `@csrf`; aksi `PUT`/`PATCH`/`DELETE` memakai `@method`.
- Tampilkan error validasi per kolom dalam bahasa Indonesia dan pertahankan nilai input sebelumnya.
- Tautan panel admin tidak ditampilkan di area publik.
- Gunakan struktur heading semantik (`h1`–`h3`) dan atribut `alt` pada gambar bermakna.

## Konvensi Tailwind CSS

- Pendekatan mobile-first dan konsisten dengan komponen yang sudah ada.
- Tidak boleh ada horizontal scroll yang tidak disengaja pada lebar viewport 360 px, 768 px, dan 1280 px.
- Tabel atau daftar admin yang lebar dibungkus container scroll horizontal atau ditata ulang agar tidak merusak navigasi.
- Gunakan kelas utilitas yang jelas; hindari CSS kustom bila utilitas Tailwind cukup.

## Konvensi Alpine.js

- Gunakan hanya untuk interaksi ringan sisi klien, terutama accordion FAQ di Pusat Bantuan.
- Accordion: setiap item tertutup secara default, dapat dibuka/tutup secara independen tanpa memuat ulang halaman, tombol dapat difokuskan, memakai `aria-expanded` dan `aria-controls`, serta jawaban tetap tersedia di DOM.
- JavaScript hanya pelengkap; validasi utama, kontrol akses, dan keamanan tetap di server.

## Keamanan

- **Tanpa hardcode kredensial.** Jangan menulis password, API key, token, atau secret di source code, dokumen, seeder, test, maupun contoh data.
- **`.env` tidak di-commit.** Sertakan hanya `.env.example` tanpa nilai rahasia bila tahapnya membutuhkan.
- **Validasi input di server** sebelum menyentuh database atau S3, mencakup kolom wajib, panjang maksimal, slug unik, status/boolean valid, `sort_order` 0–9999, keberadaan kategori, format URL, dan tipe/ukuran gambar.
- **Rute admin dilindungi** middleware `auth` dan pemeriksaan `is_admin = true` di server. Tamu diarahkan ke `/admin/login`; pengguna non-admin mendapat HTTP 403.
- **Login aman:** rate limit 5 percobaan gagal per menit per kombinasi email + IP, pesan gagal generik, password di-hash, sesi diperbarui saat login dan diinvalidasi saat logout.
- **CSRF** wajib pada semua aksi tulis admin; tidak ada rute publik dengan metode `POST`, `PUT`, `PATCH`, atau `DELETE`.
- **URL aman:** tolak skema berbahaya seperti `javascript:` pada tautan situs dan CTA hero.
- **Unggahan aman:** hanya JPG/JPEG/PNG/WebP maksimal 2 MB, SVG ditolak, MIME divalidasi di server, nama file diacak, disimpan ke S3.
- **Supabase Data API nonaktif.** Database diakses melalui koneksi PostgreSQL standar Laravel; media melalui endpoint S3-compatible.
- Pesan error produksi tidak menampilkan stack trace, query SQL, atau path internal.

## Kompatibilitas MySQL dan PostgreSQL

- Gunakan Schema Builder Laravel; jangan memakai `enum` native, kolom `SET`, atau `JSON` untuk data inti.
- Jangan memakai fungsi khusus MySQL atau PostgreSQL dalam query aplikasi. Pencarian FAQ memakai `LOWER(kolom) LIKE ?` dengan wildcard pengguna di-escape, bukan `ILIKE`.
- Tangani boolean melalui casting Eloquent dan konsistenkan timestamp/foreign key di kedua database.
- Normalisasi email menjadi huruf kecil di aplikasi sebelum disimpan/dicocokkan.
- Foreign key mengikuti PRD, termasuk `faqs.faq_category_id → faq_categories.id` dengan `ON DELETE RESTRICT`.
- Penghapusan kategori FAQ yang masih memiliki FAQ (draft maupun published) wajib ditolak dengan pesan yang menyebut jumlah FAQ; tidak ada cascade atau pemindahan otomatis.

## Verifikasi Sebelum Menyatakan Selesai

- Jalankan test otomatis yang relevan dengan tahap (misalnya `php artisan test` atau filter test terkait) dan pastikan lulus.
- Untuk perubahan skema/query: uji migrasi naik, rollback, dan naik ulang; bila memungkinkan, uji perilaku yang sama di MySQL dan PostgreSQL.
- Untuk perubahan tampilan: jalankan build aset (`npm run build` atau perintah proyek yang berlaku) dan periksa halaman pada 360 px, 768 px, dan 1280 px.
- Untuk rute/akses: verifikasi tamu diarahkan ke login, non-admin mendapat 403, Admin dapat mengakses, dan tamu tidak dapat mengakses aksi tulis.
- Untuk modul FAQ: verifikasi pencarian, filter, kombinasi keduanya, kategori tidak dikenal, hasil kosong, reset filter, accordion, dan aturan restrict hapus kategori.
- Untuk unggahan: verifikasi tipe/ukuran tidak valid ditolak dan tidak menyisakan record/objek, serta file tersimpan melalui disk S3.
- Periksa `git status` dan `git diff` untuk memastikan hanya file tahap yang berubah dan tidak ada `.env`, kredensial, atau secret yang ikut.
- Laporkan perintah verifikasi yang dijalankan beserta hasilnya. Jika ada yang belum dapat diverifikasi, nyatakan dengan jujur; jangan mengklaim selesai tanpa bukti.
