# Prompt Desain — Portal Web Universitas Jarak Jauh

Dokumen ini berisi kumpulan prompt untuk **Google Stitch**. Setiap prompt berdiri sendiri dan boleh disalin utuh tanpa membutuhkan prompt lain. Jangan menggabungkan beberapa prompt dalam satu permintaan agar hasil rancangan tetap fokus.

- Prompt **1** adalah prompt design system.
- Prompt **2–10** adalah halaman publik.
- Prompt **11–39** adalah halaman admin.
- Prompt **12 (Dashboard)** bersifat **Opsional** sesuai PRD. Jika dashboard tidak dibuat, Admin diarahkan ke halaman daftar berita setelah login.
- Semua contoh teks, nama, angka, dan tautan bersifat dummy berbahasa Indonesia. Jangan gunakan logo, kredensial, atau data pribadi nyata.
- Setiap prompt sudah meminta tampilan responsif desktop dan mobile serta tidak boleh menambah fitur di luar PRD.

## Daftar Prompt

| No | Halaman | Rute |
|---|---|---|
| 1 | Design System | — |
| 2 | Beranda | `/` |
| 3 | Daftar Berita | `/berita` |
| 4 | Detail Berita | `/berita/{slug}` |
| 5 | Halaman Statis | `/halaman/{slug}` |
| 6 | Daftar Program Studi | `/program-studi` |
| 7 | Detail Program Studi | `/program-studi/{slug}` |
| 8 | Daftar Fasilitas | `/fasilitas` |
| 9 | Detail Fasilitas | `/fasilitas/{slug}` |
| 10 | Pusat Bantuan | `/bantuan` |
| 11 | Login Admin | `/admin/login` |
| 12 | Dashboard Ringkas (Opsional) | `/admin` |
| 13 | Berita — Daftar | `/admin/berita` |
| 14 | Berita — Tambah | `/admin/berita/create` |
| 15 | Berita — Ubah | `/admin/berita/{id}/edit` |
| 16 | Halaman — Daftar | `/admin/halaman` |
| 17 | Halaman — Tambah | `/admin/halaman/create` |
| 18 | Halaman — Ubah | `/admin/halaman/{id}/edit` |
| 19 | Program Studi — Daftar | `/admin/program-studi` |
| 20 | Program Studi — Tambah | `/admin/program-studi/create` |
| 21 | Program Studi — Ubah | `/admin/program-studi/{id}/edit` |
| 22 | Fasilitas — Daftar | `/admin/fasilitas` |
| 23 | Fasilitas — Tambah | `/admin/fasilitas/create` |
| 24 | Fasilitas — Ubah | `/admin/fasilitas/{id}/edit` |
| 25 | Hero Slide — Daftar | `/admin/hero-slide` |
| 26 | Hero Slide — Tambah | `/admin/hero-slide/create` |
| 27 | Hero Slide — Ubah | `/admin/hero-slide/{id}/edit` |
| 28 | Testimoni — Daftar | `/admin/testimoni` |
| 29 | Testimoni — Tambah | `/admin/testimoni/create` |
| 30 | Testimoni — Ubah | `/admin/testimoni/{id}/edit` |
| 31 | Tautan Situs — Daftar | `/admin/site-link` |
| 32 | Tautan Situs — Tambah | `/admin/site-link/create` |
| 33 | Tautan Situs — Ubah | `/admin/site-link/{id}/edit` |
| 34 | Kategori FAQ — Daftar | `/admin/kategori-faq` |
| 35 | Kategori FAQ — Tambah | `/admin/kategori-faq/create` |
| 36 | Kategori FAQ — Ubah | `/admin/kategori-faq/{id}/edit` |
| 37 | FAQ — Daftar | `/admin/faq` |
| 38 | FAQ — Tambah | `/admin/faq/create` |
| 39 | FAQ — Ubah | `/admin/faq/{id}/edit` |

---

## 1. Design System

Rancang satu papan **design system** untuk Portal Web Universitas Jarak Jauh, situs informasi kampus daring yang terpercaya, modern, dan mudah diakses. Tampilkan sebagai papan gaya yang rapi, bukan halaman aplikasi lengkap.

Arah visual: nuansa kampus daring yang profesional dan ramah, dengan motif halus berupa garis koneksi atau simpul jaringan yang tidak berlebihan. Gunakan palet biru tua `#0B2545` sebagai warna utama, teal `#0F766E` sebagai pendukung dan warna tombol utama, kuning hangat `#F59E0B` hanya untuk aksen/sorotan dengan kontras yang cukup, serta netral slate dari terang ke gelap. Warna sukses hijau, peringatan kuning tua, dan bahaya merah dipakai konsisten untuk status.

Tipografi: **Plus Jakarta Sans** untuk heading, navigasi, dan tombol; **Inter** untuk paragraf dan isi tabel. Tampilkan skala heading, teks isi, label, dan teks bantuan.

Komponen yang wajib ditampilkan beserta variasinya:
- Header publik dengan wordmark teks "Universitas Jarak Jauh", navigasi Berita, Program Studi, Fasilitas, Pusat Bantuan, dan menu hamburger untuk mobile.
- Footer publik dengan kolom identitas, navigasi, dan tautan situs berkelompok.
- Tombol primer, sekunder, teks, dan tombol bahaya; keadaan normal, hover, fokus keyboard, dan nonaktif.
- Input teks, textarea, select, toggle aktif/nonaktif, area unggah gambar, pesan bantuan, dan pesan error validasi.
- Kartu konten dengan gambar, badge status "Terbit", "Draf", "Aktif", "Nonaktif", serta kartu kosong/empty state.
- Alert sukses, error, dan informasi; dialog konfirmasi hapus; accordion FAQ dengan ikon buka-tutup; tabel admin dengan header dan aksi baris.
- Shell admin: sidebar biru tua dengan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ, serta topbar dengan nama Admin dan tombol "Keluar".

Gaya komponen: kartu bersudut 16 px, tombol dan input bersudut 10 px, bayangan halus, garis tepi tipis, banyak ruang putih, dan target sentuh minimal 44 px. Tampilkan versi desktop dan mobile dari komponen utama.

Contoh teks: "Belajar Tanpa Batas, Raih Masa Depan", "Jelajahi Program Studi", "Cari di Pusat Bantuan", "Simpan Perubahan", "Kategori tidak dapat dihapus karena masih memiliki 3 FAQ."

Responsif: tampilkan komponen utama dalam tampilan desktop dan mobile yang berdampingan, dengan komponen tetap terbaca dan dapat digunakan pada 360 px, 768 px, dan 1280 px.

Ketentuan: seluruh teks berbahasa Indonesia, kontras warna memenuhi keterbacaan, fokus keyboard terlihat jelas, dan tidak ada komponen untuk fitur di luar PRD seperti login pengunjung, pencarian global, komentar, rating, chat, atau newsletter.

---

## 2. Beranda

Rancang halaman **Beranda** untuk Portal Web Universitas Jarak Jauh, situs informasi kampus daring yang terpercaya dan modern. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate. Tipografi Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi. Kartu bersudut 16 px dengan bayangan halus dan banyak ruang putih. Nuansa kampus daring ditampilkan lewat motif garis koneksi halus.

Susunan halaman:
1. Header publik dengan wordmark "Universitas Jarak Jauh", navigasi Berita, Program Studi, Fasilitas, Pusat Bantuan, dan menu hamburger di mobile. Jangan tampilkan tautan login admin.
2. Hero slide layar penuh pertama: gambar kampus/daring dengan lapisan biru tua, judul besar, subjudul, dan tombol CTA bila tersedia. Sertakan indikator slide serta tombol sebelumnya/berikutnya yang halus. Contoh slide pertama: judul "Belajar Tanpa Batas, Raih Masa Depan", subjudul "Program studi daring yang dirancang untuk membantu Anda berkembang dari mana saja.", CTA "Jelajahi Program Studi". Contoh slide kedua: "Kampus yang Terhubung dengan Anda", subjudul "Layanan akademik dan komunitas belajar dalam satu portal.", CTA "Kunjungi Pusat Bantuan".
3. Bagian testimoni dengan judul "Kata Mereka yang Telah Belajar Bersama Kami". Tampilkan kartu testimoni: kutipan, nama, peran/afiliasi, dan foto opsional. Contoh: "Kuliah daring membuat saya bisa tetap bekerja sambil menyelesaikan studi. Dosen dan layanan akademik sangat membantu." — Rina Kartika, Alumni Sistem Informasi; "Materi mudah diakses dan jadwal belajar lebih fleksibel." — Dimas Prasetyo, Mahasiswa Manajemen. Jangan menampilkan bintang rating.
4. Footer publik dengan identitas singkat, navigasi, dan tautan situs aktif berkelompok, misalnya grup "Layanan Akademik" berisi "Portal Akademik" dan "Perpustakaan Digital", serta grup "Informasi" berisi "Panduan Mahasiswa Baru". Hak cipta: "© 2026 Universitas Jarak Jauh".

Jangan menambah bagian berita, program studi, statistik, atau formulir di beranda karena tidak diatur PRD. Sediakan keadaan kosong yang tetap rapi: "Informasi utama akan segera hadir." bila tidak ada slide, dan "Belum ada testimoni untuk ditampilkan." bila tidak ada testimoni.

Responsif: di mobile hero tetap terbaca, teks tidak terpotong, tombol mudah disentuh, kartu testimoni menjadi satu kolom, dan navigasi berubah menjadi menu hamburger. Pastikan heading semantik dan kontras teks di atas gambar mencukupi.

---

## 3. Daftar Berita

Rancang halaman **Daftar Berita** untuk Portal Web Universitas Jarak Jauh, situs informasi kampus daring yang terpercaya dan modern. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk aksen dan tautan, aksen kuning `#F59E0B` secukupnya, serta netral slate. Tipografi Plus Jakarta Sans untuk heading dan Inter untuk isi. Kartu bersudut 16 px, bayangan halus, banyak ruang putih, dan nuansa kampus daring yang rapi.

Susunan halaman:
1. Header publik dengan wordmark "Universitas Jarak Jauh", navigasi Berita (aktif), Program Studi, Fasilitas, Pusat Bantuan, dan menu hamburger di mobile.
2. Judul halaman "Berita" dengan pengantar "Informasi dan kabar terbaru dari Universitas Jarak Jauh."
3. Daftar berita terbit dalam grid kartu: gambar sampul opsional, tanggal terbit berformat Indonesia, judul, dan ringkasan bila ada. Seluruh kartu dapat diklik menuju detail. Contoh kartu: "Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka" — 1 Juli 2026 — "Pendaftaran dibuka mulai 1 Juli hingga 15 Agustus 2026 melalui portal akademik."; "Workshop Karier Digital untuk Mahasiswa Daring" — 24 Juni 2026 — "Mahasiswa mengikuti pelatihan penyusunan portofolio dan wawancara kerja secara daring."; "Perpustakaan Digital Menambah Koleksi Jurnal Terbaru" — 12 Juni 2026 — "Koleksi jurnal bidang teknologi dan manajemen kini dapat diakses mahasiswa."
4. Bila gambar tidak ada, tampilkan bidang placeholder bermotif koneksi halus, bukan gambar rusak.
5. Footer publik dengan identitas, navigasi, dan tautan situs aktif berkelompok, misalnya "Portal Akademik" dan "Perpustakaan Digital".

Jangan menambahkan pencarian, filter, paginasi, atau bagian lain karena tidak ada di PRD. State kosong: "Belum ada berita yang diterbitkan." disertai penjelasan singkat "Kabar terbaru dari universitas akan tampil di halaman ini."

Responsif: grid menjadi satu kolom di mobile, dua kolom di tablet, dan tiga kolom di desktop; gambar mempertahankan rasio; tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 4. Detail Berita

Rancang halaman **Detail Berita** untuk Portal Web Universitas Jarak Jauh, situs informasi kampus daring yang terpercaya dan modern. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tautan dan aksen, aksen kuning `#F59E0B` secukupnya, serta netral slate. Tipografi Plus Jakarta Sans untuk heading dan Inter untuk isi berita. Banyak ruang putih dan nuansa kampus daring yang rapi.

Susunan halaman:
1. Header publik dengan wordmark "Universitas Jarak Jauh", navigasi Berita (aktif), Program Studi, Fasilitas, Pusat Bantuan, dan menu hamburger di mobile.
2. Tautan kembali "Kembali ke Berita" di atas artikel.
3. Artikel dengan lebar baca nyaman: judul besar, tanggal terbit berformat Indonesia, gambar sampul opsional dengan rasio lebar, lalu isi berita berupa paragraf yang mudah dibaca.
4. Contoh isi: judul "Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka", tanggal "1 Juli 2026", paragraf pembuka "Universitas Jarak Jauh membuka pendaftaran mahasiswa baru untuk Semester Ganjil 2026/2027 mulai 1 Juli hingga 15 Agustus 2026." Isi lanjutan menjelaskan bahwa pendaftaran dilakukan melalui portal akademik, dokumen diunggah dalam format digital, dan informasi jadwal dapat dilihat di halaman pengumuman.
5. Footer publik dengan identitas, navigasi, dan tautan situs aktif berkelompok.

Jangan menambahkan sidebar, berita terkait, komentar, rating, tombol berbagi sosial, atau formulir. Sediakan tautan kembali yang jelas di akhir artikel.

Responsif: artikel satu kolom dengan padding nyaman di mobile, lebar baca dibatasi di desktop, gambar dan teks tidak meluber, serta heading memakai struktur semantik yang benar.

---

## 5. Halaman Statis

Rancang halaman **Halaman Statis** untuk Portal Web Universitas Jarak Jauh, situs informasi kampus daring yang terpercaya dan modern. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk aksen, aksen kuning `#F59E0B` secukupnya, dan netral slate. Tipografi Plus Jakarta Sans untuk heading dan Inter untuk isi. Banyak ruang putih, sudut kartu lembut bila diperlukan, dan nuansa kampus daring yang rapi.

Susunan halaman:
1. Header publik dengan wordmark "Universitas Jarak Jauh", navigasi Berita, Program Studi, Fasilitas, Pusat Bantuan, dan menu hamburger di mobile.
2. Tautan "Kembali ke Beranda".
3. Judul halaman dan isi halaman dalam satu kolom baca yang nyaman. Jangan menampilkan meta title atau meta description sebagai konten visual.
4. Contoh isi untuk halaman "Visi dan Misi": paragraf "Universitas Jarak Jauh berkomitmen menyelenggarakan pendidikan tinggi yang inklusif, bermutu, dan dapat diakses dari mana saja." Dilanjutkan paragraf misi yang menyebut pembelajaran berbasis teknologi, layanan akademik yang responsif, serta pengembangan kompetensi mahasiswa untuk dunia kerja. Gunakan subjudul dan paragraf yang terbaca jelas.
5. Footer publik dengan identitas, navigasi, dan tautan situs aktif berkelompok.

Halaman ini tidak memiliki gambar wajib, tanggal, komentar, atau sidebar. Jangan menambahkan daftar halaman lain di dalam konten. Jika isi belum tersedia, halaman tidak perlu ditampilkan dengan state khusus karena konten tidak terbit akan menghasilkan 404; fokuskan desain pada konten yang tersedia.

Responsif: satu kolom dengan lebar baca nyaman, judul tidak terpotong di mobile, jarak antarbagian konsisten, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 6. Daftar Program Studi

Rancang halaman **Daftar Program Studi** untuk Portal Web Universitas Jarak Jauh, situs informasi kampus daring yang terpercaya dan modern. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol/tautan, aksen kuning `#F59E0B` secukupnya, dan netral slate. Tipografi Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi. Kartu bersudut 16 px, bayangan halus, dan nuansa kampus daring yang rapi.

Susunan halaman:
1. Header publik dengan wordmark "Universitas Jarak Jauh", navigasi Berita, Program Studi (aktif), Fasilitas, Pusat Bantuan, dan menu hamburger di mobile.
2. Judul "Program Studi" dengan pengantar "Pilih jalur belajar yang sesuai dengan tujuan karier Anda."
3. Daftar program studi terbit sesuai urutan dalam grid kartu: nomor urut kecil, gambar opsional, nama program studi, deskripsi singkat, dan tautan "Lihat Detail". Contoh kartu: nomor 1 "Sistem Informasi" — "Mempelajari perancangan, pengelolaan, dan pemanfaatan sistem informasi untuk kebutuhan organisasi."; nomor 2 "Manajemen" — "Membekali mahasiswa dengan kemampuan mengelola organisasi, keuangan, dan pemasaran secara strategis."; nomor 3 "Pendidikan Guru Sekolah Dasar" — "Menyiapkan pendidik yang mampu merancang pembelajaran kreatif dan inklusif."
4. Bila gambar tidak tersedia, gunakan bidang placeholder bernuansa kampus daring, bukan gambar rusak.
5. Footer publik dengan identitas, navigasi, dan tautan situs aktif berkelompok.

Jangan menambahkan filter, pencarian, jenjang, biaya kuliah, atau akreditasi karena tidak termasuk data PRD. State kosong: "Belum ada program studi yang diterbitkan."

Responsif: satu kolom di mobile, dua kolom di tablet, tiga kolom di desktop; tombol dan tautan mudah disentuh; gambar tidak menyebabkan halaman melebar pada 360 px, 768 px, dan 1280 px.

---

## 7. Detail Program Studi

Rancang halaman **Detail Program Studi** untuk Portal Web Universitas Jarak Jauh, situs informasi kampus daring yang terpercaya dan modern. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tautan/aksen, aksen kuning `#F59E0B` secukupnya, dan netral slate. Tipografi Plus Jakarta Sans untuk heading dan Inter untuk isi. Banyak ruang putih dan nuansa kampus daring yang rapi.

Susunan halaman:
1. Header publik dengan wordmark "Universitas Jarak Jauh", navigasi Berita, Program Studi (aktif), Fasilitas, Pusat Bantuan, dan menu hamburger di mobile.
2. Tautan "Kembali ke Program Studi".
3. Bagian utama dua kolom di desktop: gambar program studi opsional di satu sisi dan nama program studi, deskripsi lengkap, serta label kecil "Program Studi" di sisi lain. Di mobile, gambar tampil di atas teks. Contoh: nama "Sistem Informasi", deskripsi "Program Studi Sistem Informasi menyiapkan lulusan yang mampu merancang, mengelola, dan mengevaluasi sistem informasi untuk mendukung pengambilan keputusan organisasi." Paragraf kedua: "Pembelajaran dilaksanakan secara daring dengan kombinasi studi kasus, diskusi, dan proyek penerapan teknologi informasi."
4. Bila gambar tidak tersedia, tampilkan placeholder bermotif koneksi halus atau tata letak teks penuh yang tetap seimbang.
5. Footer publik dengan identitas, navigasi, dan tautan situs aktif berkelompok.

Jangan menambahkan daftar kurikulum, biaya, gelar, akreditasi, dosen, atau tombol pendaftaran karena tidak diatur PRD.

Responsif: dua kolom menjadi satu kolom di mobile, judul dan paragraf tidak terpotong, gambar proporsional, serta tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 8. Daftar Fasilitas

Rancang halaman **Daftar Fasilitas** untuk Portal Web Universitas Jarak Jauh, situs informasi kampus daring yang terpercaya dan modern. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol/tautan, aksen kuning `#F59E0B` secukupnya, dan netral slate. Tipografi Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi. Kartu bersudut 16 px, bayangan halus, dan nuansa kampus daring yang rapi.

Susunan halaman:
1. Header publik dengan wordmark "Universitas Jarak Jauh", navigasi Berita, Program Studi, Fasilitas (aktif), Pusat Bantuan, dan menu hamburger di mobile.
2. Judul "Fasilitas" dengan pengantar "Sarana dan layanan pendukung yang tersedia untuk pengalaman belajar Anda."
3. Daftar fasilitas aktif sesuai urutan dalam grid kartu: nomor urut kecil, gambar opsional, nama fasilitas, deskripsi singkat, dan tautan "Lihat Detail". Contoh kartu: nomor 1 "Perpustakaan Digital" — "Akses koleksi buku elektronik, jurnal, dan bahan belajar kapan saja melalui portal perpustakaan."; nomor 2 "Laboratorium Komputer Virtual" — "Lingkungan praktikum daring untuk mendukung mata kuliah berbasis teknologi."; nomor 3 "Ruang Diskusi Daring" — "Forum kelas dan ruang kolaborasi untuk belajar bersama dosen dan mahasiswa."
4. Bila gambar tidak tersedia, tampilkan placeholder bernuansa kampus daring yang rapi.
5. Footer publik dengan identitas, navigasi, dan tautan situs aktif berkelompok.

Jangan menambahkan filter, pencarian, kapasitas, lokasi, atau jadwal karena tidak ada dalam data PRD. State kosong: "Belum ada fasilitas yang ditampilkan."

Responsif: satu kolom di mobile, dua kolom di tablet, tiga kolom di desktop; gambar dan teks tidak meluber pada 360 px, 768 px, dan 1280 px.

---

## 9. Detail Fasilitas

Rancang halaman **Detail Fasilitas** untuk Portal Web Universitas Jarak Jauh, situs informasi kampus daring yang terpercaya dan modern. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tautan/aksen, aksen kuning `#F59E0B` secukupnya, dan netral slate. Tipografi Plus Jakarta Sans untuk heading dan Inter untuk isi. Banyak ruang putih dan nuansa kampus daring yang rapi.

Susunan halaman:
1. Header publik dengan wordmark "Universitas Jarak Jauh", navigasi Berita, Program Studi, Fasilitas (aktif), Pusat Bantuan, dan menu hamburger di mobile.
2. Tautan "Kembali ke Fasilitas".
3. Bagian utama dua kolom di desktop: gambar fasilitas opsional di satu sisi, lalu label kecil "Fasilitas", nama fasilitas, dan deskripsi lengkap di sisi lain. Di mobile, gambar tampil di atas teks. Contoh: nama "Perpustakaan Digital", deskripsi "Perpustakaan Digital menyediakan akses koleksi buku elektronik, jurnal ilmiah, dan bahan belajar yang dapat dibuka kapan saja melalui portal perpustakaan." Paragraf kedua: "Mahasiswa dapat menggunakan koleksi untuk mendukung perkuliahan, penelitian, dan pengembangan kompetensi mandiri."
4. Bila gambar tidak tersedia, gunakan placeholder bermotif koneksi halus atau tata letak teks penuh yang tetap seimbang.
5. Footer publik dengan identitas, navigasi, dan tautan situs aktif berkelompok.

Jangan menambahkan jam operasional, lokasi, kapasitas, galeri, atau tombol pemesanan karena tidak diatur PRD.

Responsif: dua kolom menjadi satu kolom di mobile, gambar proporsional, teks mudah dibaca, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 10. Pusat Bantuan

Rancang halaman **Pusat Bantuan** untuk Portal Web Universitas Jarak Jauh, situs informasi kampus daring yang terpercaya dan modern. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama dan filter aktif, aksen kuning `#F59E0B` secukupnya, dan netral slate. Tipografi Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi. Kartu bersudut 16 px, bayangan halus, banyak ruang putih, dan nuansa kampus daring yang ramah.

Susunan halaman:
1. Header publik dengan wordmark "Universitas Jarak Jauh", navigasi Berita, Program Studi, Fasilitas, Pusat Bantuan (aktif), dan menu hamburger di mobile.
2. Bagian pembuka dengan judul "Pusat Bantuan" dan pengantar "Temukan jawaban atas pertanyaan Anda tentang layanan akademik dan penggunaan portal."
3. Area pencarian dan filter dalam satu panel:
   - Input pencarian dengan label "Cari pertanyaan atau kata kunci", placeholder "Contoh: KRS, cuti akademik, atau transkrip", dan tombol "Cari". Parameter URL yang dipakai adalah `q`.
   - Filter kategori berlabel "Kategori" berupa deretan pill yang dapat dipilih: "Semua Kategori", "Akademik", "Administrasi", "Layanan Portal", "Keuangan". Pill aktif berwarna teal. Di mobile, pill dapat digulir horizontal di dalam area filter tanpa membuat halaman melebar. Parameter URL yang dipakai adalah `kategori`.
   - Pencarian dan kategori dapat dipakai bersamaan. Nilai pencarian dan kategori aktif harus tetap terlihat pada input/filter setelah halaman dimuat ulang.
4. Daftar FAQ dikelompokkan per kategori sesuai urutan. Setiap kategori memiliki judul dan deskripsi singkat, misalnya "Akademik — Pertanyaan seputar KRS, cuti akademik, dan kegiatan belajar." Setiap FAQ adalah item accordion dengan tombol pertanyaan, ikon plus/minus atau chevron, dan panel jawaban di bawahnya. Semua item tertutup secara default, dapat dibuka/tutup secara independen, dan beberapa item boleh terbuka bersamaan. Contoh item: "Bagaimana cara mengisi KRS?" dengan jawaban "Masuk ke portal akademik, pilih menu KRS, lalu pilih mata kuliah sesuai jadwal. Pastikan total SKS sesuai batas yang ditentukan."; "Bagaimana cara mengajukan cuti akademik?" dengan jawaban "Ajukan permohonan melalui portal akademik dan unggah dokumen pendukung. Permohonan akan ditinjau oleh program studi."
5. Keadaan kosong wajib dibedakan:
   - Kategori tidak dikenal: pesan "Kategori tidak ditemukan" dengan penjelasan "Kategori yang Anda pilih tidak tersedia." dan tautan "Reset Filter" menuju tampilan tanpa filter.
   - Pencarian atau kombinasi filter tanpa hasil: pesan "FAQ tidak ditemukan" dengan penjelasan "Coba gunakan kata kunci lain atau reset filter untuk melihat semua pertanyaan." dan tautan "Reset Filter".
   - Belum ada FAQ terbit sama sekali: pesan "Belum ada FAQ yang tersedia." tanpa tautan reset bila tidak ada filter aktif.
6. Footer publik dengan identitas, navigasi, dan tautan situs aktif berkelompok.

Jangan menambahkan formulir kontak, tiket bantuan, live chat, FAQ populer, pencarian global, atau fitur vote/feedback. Tautan reset tidak boleh mengubah parameter secara paksa selain membawa pengguna ke `/bantuan` tanpa filter.

Responsif dan aksesibilitas: di mobile semua kontrol tersusun vertikal dan mudah disentuh; tombol pertanyaan memenuhi lebar kartu, memiliki fokus keyboard yang jelas, dan memakai indikator buka/tutup yang tidak hanya bergantung pada warna. Tidak ada horizontal scroll halaman pada 360 px, 768 px, dan 1280 px.

---

## 11. Login Admin

Rancang halaman **Login Admin** untuk Portal Web Universitas Jarak Jauh, situs informasi kampus daring yang terpercaya dan modern. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate. Tipografi Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi. Nuansa kampus daring ditampilkan lewat panel visual dengan motif garis koneksi halus.

Susunan halaman:
1. Tata letak dua panel di desktop. Panel kiri biru tua berisi wordmark "Universitas Jarak Jauh", label "Panel Admin", judul "Satu pintu untuk mengelola informasi kampus.", dan motif garis koneksi halus. Panel kanan berlatar terang berisi kartu form login.
2. Kartu form: judul "Masuk Panel Admin", teks pengantar "Gunakan akun Admin yang terdaftar untuk melanjutkan.", field "Email" dengan placeholder "nama@universitas.ac.id", field "Password" dengan placeholder "Masukkan password", dan tombol lebar "Masuk".
3. Tampilkan contoh alert error di atas form: "Email atau password yang Anda masukkan salah." dengan ikon peringatan. Sertakan juga varian pesan rate limit: "Terlalu banyak percobaan masuk. Silakan coba lagi dalam 1 menit."
4. Di bagian bawah kartu atau halaman, tampilkan teks kecil "© 2026 Universitas Jarak Jauh".

Jangan menampilkan tautan daftar akun, lupa password, login pengunjung, tombol media sosial, atau opsi "Ingat saya". Jangan menuliskan contoh email/password yang tampak seperti kredensial asli.

Responsif: di mobile panel visual diringkas menjadi header biru tua di atas kartu atau dihilangkan, form tetap menjadi fokus utama, tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px. Fokus keyboard dan label field harus jelas.

---

## 12. Dashboard Ringkas (Opsional)

Rancang halaman **Dashboard Ringkas** untuk panel Admin Portal Web Universitas Jarak Jauh. Halaman ini bersifat opsional sesuai PRD; jika tidak dibuat, Admin diarahkan ke halaman daftar berita. Gunakan palet biru tua `#0B2545`, teal `#0F766E`, aksen kuning `#F59E0B` secukupnya, dan netral slate. Tipografi Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor (aktif), Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; menu aktif ditandai teal/kuning. Topbar putih berisi nama Admin "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer dengan tombol menu.

Susunan konten:
1. Judul "Dasbor" dan sapaan "Selamat datang kembali, Admin."
2. Contoh kartu ringkasan konten sederhana tanpa grafik: "Berita" — 12 konten, "8 terbit · 4 draf"; "Program Studi" — 6 konten; "Fasilitas" — 8 konten; "FAQ" — 30 konten, "24 terbit · 6 draf".
3. Bagian "Akses Cepat" berisi tautan/tombol: "Tulis Berita", "Tambah FAQ", "Kelola Hero Slide", dan "Buka Pusat Bantuan".
4. Ruang kosong yang cukup dan tidak ada grafik analitik, laporan, aktivitas terbaru, atau statistik pengunjung.

Responsif: kartu ringkasan menjadi satu kolom di mobile dan dua kolom di tablet; tombol mudah disentuh; sidebar berubah menjadi drawer; tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 13. Berita — Daftar

Rancang halaman **Daftar Berita Admin** untuk Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E`, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua berisi wordmark "Panel Admin UJJ" dan menu Dasbor, Berita (aktif), Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi nama "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer dengan tombol menu.

Susunan konten:
1. Header halaman: judul "Berita", pengantar "Kelola berita yang tampil di halaman publik.", dan tombol utama "+ Tambah Berita" di kanan (di mobile menjadi tombol lebar).
2. Banner sukses contoh: "Berita berhasil dihapus."
3. Tabel dalam kartu putih dengan wrapper scroll horizontal: kolom "Berita" (thumbnail opsional, judul, slug kecil), "Status" berupa badge ("Terbit" hijau/teal, "Draf" abu-abu), "Tanggal Terbit", dan "Aksi" berisi tautan "Ubah" dan tombol "Hapus" berwarna bahaya.
4. Contoh baris: "Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka" dengan slug "pendaftaran-semester-ganjil-2026", status "Terbit", tanggal "1 Juli 2026"; "Workshop Karier Digital untuk Mahasiswa Daring" dengan slug "workshop-karier-digital", status "Draf", tanggal "—".
5. Dialog konfirmasi hapus: "Hapus berita ini?" dengan penjelasan "Berita dan gambar sampul terkait akan dihapus. Tindakan ini tidak dapat dibatalkan." serta tombol "Batal" dan "Hapus".
6. State kosong: "Belum ada berita." dengan teks "Tambahkan berita pertama untuk mulai mengisi halaman publik." dan tombol "+ Tambah Berita".

Jangan menambahkan pencarian, filter status, aksi massal, atau paginasi karena tidak diatur PRD. Responsif: tabel tidak mendorong lebar halaman pada 360 px, 768 px, dan 1280 px; aksi tetap mudah dijangkau.

---

## 14. Berita — Tambah

Rancang halaman **Tambah Berita** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita (aktif), Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Berita", judul "Tambah Berita", dan pengantar "Isi informasi berita, lalu simpan sebagai draf atau terbitkan."
2. Form dalam kartu putih, dua kolom di desktop untuk field pendek dan satu kolom di mobile. Field wajib bertanda `*`:
   - "Judul" `*` dengan placeholder "Contoh: Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka" dan bantuan "Maksimal 255 karakter."
   - "Slug" `*` dengan placeholder "pendaftaran-semester-ganjil-2026" dan bantuan "Gunakan huruf kecil, angka, dan tanda hubung. Harus unik."
   - "Ringkasan (opsional)" berupa textarea singkat dengan placeholder "Tuliskan ringkasan singkat berita."
   - "Isi Berita" `*` berupa textarea tinggi dengan contoh isi pembuka "Universitas Jarak Jauh membuka pendaftaran mahasiswa baru untuk Semester Ganjil 2026/2027."
   - "Gambar Sampul (opsional)" berupa area unggah dengan teks "Tarik gambar ke sini atau pilih file" dan bantuan "JPG, PNG, atau WebP. Maksimal 2 MB."
   - "Status" `*` berupa pilihan "Draf" dan "Terbit".
   - "Tanggal Terbit (opsional)" dengan bantuan "Kosongkan untuk diisi otomatis saat status diubah menjadi Terbit."
3. Tombol "Simpan" berwarna teal dan tombol sekunder "Batal".
4. Tampilkan contoh keadaan error pada field "Judul": garis tepi merah dan pesan "Judul wajib diisi." di bawah field.

Jangan menambahkan editor WYSIWYG, SEO tambahan, penjadwalan, atau pengaturan penulis karena tidak diatur PRD. Responsif: semua field satu kolom di mobile, area unggah tidak melebar, tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 15. Berita — Ubah

Rancang halaman **Ubah Berita** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita (aktif), Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Berita", judul "Ubah Berita", dan pengantar "Perbarui informasi berita, lalu simpan perubahan."
2. Form dalam kartu putih dengan field wajib bertanda `*`:
   - "Judul" `*` terisi "Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka", bantuan "Maksimal 255 karakter."
   - "Slug" `*` terisi "pendaftaran-semester-ganjil-2026", bantuan "Harus unik."
   - "Ringkasan (opsional)" terisi "Pendaftaran dibuka mulai 1 Juli hingga 15 Agustus 2026 melalui portal akademik."
   - "Isi Berita" `*` terisi contoh paragraf pembuka dan lanjutan.
   - "Gambar Sampul (opsional)" menampilkan pratinjau gambar saat ini beserta tombol "Ganti Gambar" dan "Hapus Gambar", dengan bantuan "JPG, PNG, atau WebP. Maksimal 2 MB."
   - "Status" `*` memilih "Terbit".
   - "Tanggal Terbit (opsional)" terisi "01/07/2026" dengan bantuan "Diisi otomatis saat pertama kali diterbitkan bila dikosongkan."
3. Tombol "Perbarui" berwarna teal dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Slug": "Slug sudah digunakan. Gunakan slug lain." dengan garis tepi merah.

Jangan menambahkan riwayat perubahan, tombol pratinjau, atau pengaturan lain di luar PRD. Responsif: satu kolom di mobile, pratinjau gambar proporsional, tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 16. Halaman — Daftar

Rancang halaman **Daftar Halaman Admin** untuk Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E`, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman (aktif), Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Header halaman: judul "Halaman", pengantar "Kelola halaman statis seperti profil, panduan, dan kebijakan.", tombol "+ Tambah Halaman".
2. Tabel dalam kartu putih dengan wrapper scroll horizontal: kolom "Judul" (judul dan slug kecil), "Status" (badge "Terbit" atau "Draf"), dan "Aksi" ("Ubah", "Hapus").
3. Contoh baris: "Visi dan Misi" / "visi-dan-misi" / "Terbit"; "Panduan Mahasiswa Baru" / "panduan-mahasiswa-baru" / "Draf"; "Kebijakan Privasi" / "kebijakan-privasi" / "Terbit".
4. Dialog konfirmasi hapus: "Hapus halaman ini?" dengan penjelasan "Halaman akan dihapus permanen. Tindakan ini tidak dapat dibatalkan." serta tombol "Batal" dan "Hapus".
5. State kosong: "Belum ada halaman statis." dengan teks "Tambahkan halaman pertama untuk melengkapi informasi universitas." dan tombol "+ Tambah Halaman".

Jangan menambahkan pencarian, filter, aksi massal, atau paginasi. Responsif: tabel dapat digulir horizontal di dalam kartunya tanpa membuat halaman melebar pada 360 px, 768 px, dan 1280 px.

---

## 17. Halaman — Tambah

Rancang halaman **Tambah Halaman** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman (aktif), Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Halaman", judul "Tambah Halaman", pengantar "Buat halaman statis baru untuk situs publik."
2. Form dalam kartu putih dengan field wajib bertanda `*`:
   - "Judul" `*` dengan placeholder "Contoh: Visi dan Misi" dan bantuan "Maksimal 255 karakter."
   - "Slug" `*` dengan placeholder "visi-dan-misi" dan bantuan "Gunakan huruf kecil, angka, dan tanda hubung. Harus unik."
   - "Isi Halaman" `*` berupa textarea tinggi dengan contoh teks "Universitas Jarak Jauh berkomitmen menyelenggarakan pendidikan tinggi yang inklusif, bermutu, dan dapat diakses dari mana saja."
   - "Meta Title (opsional)" dengan placeholder "Visi dan Misi | Universitas Jarak Jauh" dan bantuan "Maksimal 255 karakter."
   - "Meta Description (opsional)" berupa textarea dengan placeholder "Visi, misi, dan nilai Universitas Jarak Jauh dalam menyelenggarakan pendidikan tinggi secara daring." dan bantuan "Maksimal 500 karakter."
   - "Status" `*` berupa pilihan "Draf" dan "Terbit", dengan "Draf" terpilih.
3. Tombol "Simpan" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Slug": "Slug wajib diisi." dengan garis tepi merah.

Jangan menambahkan editor WYSIWYG, gambar sampul, atau pengaturan tambahan di luar PRD. Responsif: satu kolom di mobile, textarea nyaman digunakan, tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 18. Halaman — Ubah

Rancang halaman **Ubah Halaman** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman (aktif), Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Halaman", judul "Ubah Halaman", pengantar "Perbarui isi dan status halaman statis."
2. Form dalam kartu putih:
   - "Judul" `*` terisi "Panduan Mahasiswa Baru".
   - "Slug" `*` terisi "panduan-mahasiswa-baru" dengan bantuan "Harus unik."
   - "Isi Halaman" `*` terisi paragraf contoh: "Selamat datang di Universitas Jarak Jauh. Panduan ini membantu mahasiswa baru memahami alur registrasi, pengisian KRS, dan penggunaan portal akademik."
   - "Meta Title (opsional)" terisi "Panduan Mahasiswa Baru | Universitas Jarak Jauh".
   - "Meta Description (opsional)" terisi "Langkah-langkah registrasi, pengisian KRS, dan penggunaan portal akademik bagi mahasiswa baru."
   - "Status" `*` memilih "Draf".
3. Tombol "Perbarui" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Meta Description": "Meta description maksimal 500 karakter." dengan garis tepi merah.

Jangan menambahkan riwayat versi, pratinjau, atau pengaturan di luar PRD. Responsif: satu kolom di mobile, tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 19. Program Studi — Daftar

Rancang halaman **Daftar Program Studi Admin** untuk Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E`, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi (aktif), Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Header halaman: judul "Program Studi", pengantar "Kelola program studi dan urutan tampilnya di halaman publik.", tombol "+ Tambah Program Studi".
2. Tabel dalam kartu putih dengan wrapper scroll horizontal: kolom "Urutan", "Program Studi" (thumbnail opsional, nama, slug kecil), "Status" ("Terbit" atau "Draf"), dan "Aksi" ("Ubah", "Hapus").
3. Contoh baris sesuai urutan: 1 "Sistem Informasi" / "sistem-informasi" / "Terbit"; 2 "Manajemen" / "manajemen" / "Terbit"; 3 "Pendidikan Guru Sekolah Dasar" / "pendidikan-guru-sekolah-dasar" / "Draf".
4. Dialog konfirmasi hapus: "Hapus program studi ini?" dengan penjelasan "Program studi dan gambar terkait akan dihapus. Tindakan ini tidak dapat dibatalkan." serta tombol "Batal" dan "Hapus".
5. State kosong: "Belum ada program studi." dengan teks "Tambahkan program studi pertama untuk ditampilkan di situs publik." dan tombol "+ Tambah Program Studi".

Jangan menambahkan filter, pencarian, aksi massal, drag-and-drop, atau paginasi. Responsif: tabel dapat digulir horizontal di dalam kartu tanpa membuat halaman melebar pada 360 px, 768 px, dan 1280 px.

---

## 20. Program Studi — Tambah

Rancang halaman **Tambah Program Studi** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi (aktif), Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Program Studi", judul "Tambah Program Studi", pengantar "Tambahkan program studi baru beserta urutan tampilnya."
2. Form dalam kartu putih dengan field wajib bertanda `*`:
   - "Nama Program Studi" `*` dengan placeholder "Contoh: Sistem Informasi" dan bantuan "Maksimal 255 karakter."
   - "Slug" `*` dengan placeholder "sistem-informasi" dan bantuan "Harus unik."
   - "Deskripsi" `*` berupa textarea dengan contoh "Program Studi Sistem Informasi menyiapkan lulusan yang mampu merancang, mengelola, dan mengevaluasi sistem informasi untuk mendukung pengambilan keputusan organisasi."
   - "Gambar (opsional)" berupa area unggah dengan teks "Tarik gambar ke sini atau pilih file" dan bantuan "JPG, PNG, atau WebP. Maksimal 2 MB."
   - "Status" `*` berupa pilihan "Draf" dan "Terbit".
   - "Urutan Tampil" `*` berupa input angka terisi "1" dengan bantuan "Bilangan bulat 0–9999. Angka lebih kecil tampil lebih dahulu."
3. Tombol "Simpan" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Urutan Tampil": "Urutan tampil harus berupa angka antara 0 dan 9999." dengan garis tepi merah.

Jangan menambahkan field jenjang, biaya, akreditasi, atau mata kuliah. Responsif: satu kolom di mobile, area unggah proporsional, tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 21. Program Studi — Ubah

Rancang halaman **Ubah Program Studi** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi (aktif), Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Program Studi", judul "Ubah Program Studi", pengantar "Perbarui informasi program studi dan urutan tampilnya."
2. Form dalam kartu putih:
   - "Nama Program Studi" `*` terisi "Manajemen".
   - "Slug" `*` terisi "manajemen" dengan bantuan "Harus unik."
   - "Deskripsi" `*` terisi "Program Studi Manajemen membekali mahasiswa dengan kemampuan mengelola organisasi, keuangan, dan pemasaran secara strategis." dan paragraf lanjutan.
   - "Gambar (opsional)" menampilkan pratinjau gambar saat ini dengan tombol "Ganti Gambar" dan "Hapus Gambar", serta bantuan "JPG, PNG, atau WebP. Maksimal 2 MB."
   - "Status" `*` memilih "Terbit".
   - "Urutan Tampil" `*` terisi "2" dengan bantuan "Bilangan bulat 0–9999."
3. Tombol "Perbarui" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Nama Program Studi": "Nama program studi wajib diisi." dengan garis tepi merah.

Jangan menambahkan pratinjau halaman publik, riwayat perubahan, atau field di luar PRD. Responsif: satu kolom di mobile, pratinjau gambar proporsional, tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 22. Fasilitas — Daftar

Rancang halaman **Daftar Fasilitas Admin** untuk Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E`, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas (aktif), Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Header halaman: judul "Fasilitas", pengantar "Kelola fasilitas, status aktif, dan urutan tampilnya.", tombol "+ Tambah Fasilitas".
2. Tabel dalam kartu putih dengan wrapper scroll horizontal: kolom "Urutan", "Fasilitas" (thumbnail opsional, nama, slug kecil), "Status" (badge "Aktif" atau "Nonaktif"), dan "Aksi" ("Ubah", "Hapus").
3. Contoh baris: 1 "Perpustakaan Digital" / "perpustakaan-digital" / "Aktif"; 2 "Laboratorium Komputer Virtual" / "laboratorium-komputer-virtual" / "Aktif"; 3 "Ruang Diskusi Daring" / "ruang-diskusi-daring" / "Nonaktif".
4. Dialog konfirmasi hapus: "Hapus fasilitas ini?" dengan penjelasan "Fasilitas dan gambar terkait akan dihapus. Tindakan ini tidak dapat dibatalkan." serta tombol "Batal" dan "Hapus".
5. State kosong: "Belum ada fasilitas." dengan teks "Tambahkan fasilitas pertama untuk ditampilkan di situs publik." dan tombol "+ Tambah Fasilitas".

Jangan menambahkan filter, pencarian, aksi massal, atau paginasi. Responsif: tabel dapat digulir horizontal di dalam kartu tanpa membuat halaman melebar pada 360 px, 768 px, dan 1280 px.

---

## 23. Fasilitas — Tambah

Rancang halaman **Tambah Fasilitas** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas (aktif), Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Fasilitas", judul "Tambah Fasilitas", pengantar "Tambahkan fasilitas baru beserta status dan urutannya."
2. Form dalam kartu putih dengan field wajib bertanda `*`:
   - "Nama Fasilitas" `*` dengan placeholder "Contoh: Perpustakaan Digital" dan bantuan "Maksimal 255 karakter."
   - "Slug" `*` dengan placeholder "perpustakaan-digital" dan bantuan "Harus unik."
   - "Deskripsi" `*` berupa textarea dengan contoh "Perpustakaan Digital menyediakan akses koleksi buku elektronik, jurnal ilmiah, dan bahan belajar yang dapat dibuka kapan saja melalui portal perpustakaan."
   - "Gambar (opsional)" berupa area unggah dengan teks "Tarik gambar ke sini atau pilih file" dan bantuan "JPG, PNG, atau WebP. Maksimal 2 MB."
   - "Urutan Tampil" `*` berupa input angka terisi "1" dengan bantuan "Bilangan bulat 0–9999."
   - "Status Aktif" berupa toggle dengan label "Aktifkan fasilitas" dan bantuan "Fasilitas nonaktif tidak tampil di halaman publik."
3. Tombol "Simpan" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Slug": "Slug sudah digunakan. Gunakan slug lain." dengan garis tepi merah.

Jangan menambahkan jam operasional, lokasi, kapasitas, atau galeri. Responsif: satu kolom di mobile, toggle dan tombol mudah disentuh, area unggah proporsional, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 24. Fasilitas — Ubah

Rancang halaman **Ubah Fasilitas** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas (aktif), Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Fasilitas", judul "Ubah Fasilitas", pengantar "Perbarui informasi fasilitas, status aktif, dan urutannya."
2. Form dalam kartu putih:
   - "Nama Fasilitas" `*` terisi "Laboratorium Komputer Virtual".
   - "Slug" `*` terisi "laboratorium-komputer-virtual" dengan bantuan "Harus unik."
   - "Deskripsi" `*` terisi "Laboratorium Komputer Virtual menyediakan lingkungan praktikum daring untuk mendukung mata kuliah berbasis teknologi."
   - "Gambar (opsional)" menampilkan pratinjau gambar saat ini dengan tombol "Ganti Gambar" dan "Hapus Gambar", bantuan "JPG, PNG, atau WebP. Maksimal 2 MB."
   - "Urutan Tampil" `*` terisi "2" dengan bantuan "Bilangan bulat 0–9999."
   - "Status Aktif" berupa toggle dalam keadaan aktif dengan label "Aktifkan fasilitas" dan bantuan "Nonaktifkan untuk menyembunyikan dari halaman publik."
3. Tombol "Perbarui" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Deskripsi": "Deskripsi wajib diisi." dengan garis tepi merah.

Jangan menambahkan pratinjau publik, riwayat perubahan, atau field tambahan. Responsif: satu kolom di mobile, pratinjau gambar proporsional, toggle dan tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 25. Hero Slide — Daftar

Rancang halaman **Daftar Hero Slide Admin** untuk Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E`, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide (aktif), Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Header halaman: judul "Hero Slide", pengantar "Kelola slide banner beranda, urutan, dan status aktifnya.", tombol "+ Tambah Hero Slide".
2. Tabel dalam kartu putih dengan wrapper scroll horizontal: kolom "Urutan", "Slide" (thumbnail gambar wajib, judul, subjudul singkat), "Status" ("Aktif" atau "Nonaktif"), dan "Aksi" ("Ubah", "Hapus").
3. Contoh baris: 1 "Belajar Tanpa Batas, Raih Masa Depan" / "Program studi daring untuk berkembang dari mana saja." / "Aktif"; 2 "Kampus yang Terhubung dengan Anda" / "Layanan akademik dan komunitas belajar dalam satu portal." / "Nonaktif".
4. Dialog konfirmasi hapus: "Hapus hero slide ini?" dengan penjelasan "Slide dan gambar terkait akan dihapus. Tindakan ini tidak dapat dibatalkan." serta tombol "Batal" dan "Hapus".
5. State kosong: "Belum ada hero slide." dengan teks "Tambahkan slide agar beranda menampilkan banner utama." dan tombol "+ Tambah Hero Slide".

Jangan menambahkan pratinjau slider, filter, pencarian, aksi massal, atau drag-and-drop. Responsif: tabel dapat digulir horizontal di dalam kartu tanpa membuat halaman melebar pada 360 px, 768 px, dan 1280 px.

---

## 26. Hero Slide — Tambah

Rancang halaman **Tambah Hero Slide** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide (aktif), Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Hero Slide", judul "Tambah Hero Slide", pengantar "Buat slide banner baru untuk beranda."
2. Form dalam kartu putih dengan field wajib bertanda `*`:
   - "Judul" `*` dengan placeholder "Contoh: Belajar Tanpa Batas, Raih Masa Depan".
   - "Subjudul (opsional)" dengan placeholder "Program studi daring yang dirancang untuk membantu Anda berkembang dari mana saja." dan bantuan "Maksimal 255 karakter."
   - "Gambar" `*` berupa area unggah dengan teks "Tarik gambar ke sini atau pilih file" dan bantuan "Wajib diisi. JPG, PNG, atau WebP. Maksimal 2 MB."
   - Kelompok "Tombol CTA (opsional)" berisi "Label CTA" dengan placeholder "Jelajahi Program Studi" (bantuan "Maksimal 100 karakter.") dan "URL CTA" dengan placeholder "/program-studi" (bantuan "Isi keduanya atau kosongkan keduanya. Gunakan URL http:// atau https:// maupun path internal yang diawali /.")
   - "Urutan Tampil" `*` berupa input angka terisi "1" dengan bantuan "Bilangan bulat 0–9999."
   - "Status Aktif" berupa toggle aktif dengan label "Aktifkan slide" dan bantuan "Slide nonaktif tidak tampil di beranda."
3. Tombol "Simpan" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Gambar": "Gambar wajib diunggah." dengan garis tepi area unggah berwarna merah.

Jangan menambahkan field tombol kedua, video, atau pengaturan overlay. Responsif: satu kolom di mobile, area unggah proporsional, field CTA tersusun vertikal, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 27. Hero Slide — Ubah

Rancang halaman **Ubah Hero Slide** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide (aktif), Testimoni, Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Hero Slide", judul "Ubah Hero Slide", pengantar "Perbarui konten slide, status aktif, dan urutannya."
2. Form dalam kartu putih:
   - "Judul" `*` terisi "Kampus yang Terhubung dengan Anda".
   - "Subjudul (opsional)" terisi "Layanan akademik dan komunitas belajar dalam satu portal."
   - "Gambar" `*` menampilkan pratinjau gambar saat ini dengan tombol "Ganti Gambar", bantuan "Wajib diisi. JPG, PNG, atau WebP. Maksimal 2 MB." Jangan sediakan tombol hapus gambar karena gambar wajib.
   - Kelompok "Tombol CTA (opsional)" berisi "Label CTA" terisi "Kunjungi Pusat Bantuan" dan "URL CTA" terisi "/bantuan", dengan bantuan bahwa keduanya harus diisi bersamaan.
   - "Urutan Tampil" `*` terisi "2".
   - "Status Aktif" berupa toggle dalam keadaan nonaktif dengan label "Aktifkan slide".
3. Tombol "Perbarui" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "URL CTA": "URL tidak valid. Gunakan alamat http:// atau https:// atau path internal yang diawali /." dengan garis tepi merah.

Jangan menambahkan pengaturan overlay, video, atau field di luar PRD. Responsif: satu kolom di mobile, pratinjau gambar proporsional, toggle dan tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 28. Testimoni — Daftar

Rancang halaman **Daftar Testimoni Admin** untuk Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E`, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni (aktif), Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Header halaman: judul "Testimoni", pengantar "Kelola testimoni yang tampil di beranda, urutan, dan status aktifnya.", tombol "+ Tambah Testimoni".
2. Tabel dalam kartu putih dengan wrapper scroll horizontal: kolom "Urutan", "Testimoni" (foto opsional berbentuk lingkaran, nama, peran/afiliasi, kutipan singkat), "Status" ("Aktif" atau "Nonaktif"), dan "Aksi" ("Ubah", "Hapus").
3. Contoh baris: 1 "Rina Kartika" / "Alumni Sistem Informasi" / "Kuliah daring membuat saya bisa tetap bekerja sambil menyelesaikan studi." / "Aktif"; 2 "Dimas Prasetyo" / "Mahasiswa Manajemen" / "Materi mudah diakses dan jadwal belajar lebih fleksibel." / "Nonaktif".
4. Dialog konfirmasi hapus: "Hapus testimoni ini?" dengan penjelasan "Testimoni dan foto terkait akan dihapus. Tindakan ini tidak dapat dibatalkan." serta tombol "Batal" dan "Hapus".
5. State kosong: "Belum ada testimoni." dengan teks "Tambahkan testimoni pertama untuk ditampilkan di beranda." dan tombol "+ Tambah Testimoni".

Jangan menambahkan rating bintang, filter, pencarian, aksi massal, atau paginasi. Responsif: tabel dapat digulir horizontal di dalam kartu tanpa membuat halaman melebar pada 360 px, 768 px, dan 1280 px.

---

## 29. Testimoni — Tambah

Rancang halaman **Tambah Testimoni** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni (aktif), Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Testimoni", judul "Tambah Testimoni", pengantar "Tambahkan testimoni baru untuk ditampilkan di beranda."
2. Form dalam kartu putih dengan field wajib bertanda `*`:
   - "Nama" `*` dengan placeholder "Contoh: Rina Kartika" dan bantuan "Maksimal 255 karakter."
   - "Peran/Afiliasi (opsional)" dengan placeholder "Alumni Sistem Informasi" dan bantuan "Maksimal 255 karakter."
   - "Kutipan" `*` berupa textarea dengan contoh "Kuliah daring membuat saya bisa tetap bekerja sambil menyelesaikan studi. Dosen dan layanan akademik sangat membantu."
   - "Foto (opsional)" berupa area unggah dengan teks "Tarik foto ke sini atau pilih file" dan bantuan "JPG, PNG, atau WebP. Maksimal 2 MB."
   - "Urutan Tampil" `*` berupa input angka terisi "1" dengan bantuan "Bilangan bulat 0–9999."
   - "Status Aktif" berupa toggle aktif dengan label "Aktifkan testimoni" dan bantuan "Testimoni nonaktif tidak tampil di beranda."
3. Tombol "Simpan" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Kutipan": "Kutipan wajib diisi." dengan garis tepi merah.

Jangan menambahkan rating, gelar tambahan, atau tautan media sosial. Responsif: satu kolom di mobile, area unggah proporsional, toggle dan tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 30. Testimoni — Ubah

Rancang halaman **Ubah Testimoni** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni (aktif), Tautan Situs, Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Testimoni", judul "Ubah Testimoni", pengantar "Perbarui testimoni, status aktif, dan urutannya."
2. Form dalam kartu putih:
   - "Nama" `*` terisi "Dimas Prasetyo".
   - "Peran/Afiliasi (opsional)" terisi "Mahasiswa Manajemen".
   - "Kutipan" `*` terisi "Materi mudah diakses dan jadwal belajar lebih fleksibel. Forum diskusi membantu saya memahami materi."
   - "Foto (opsional)" menampilkan pratinjau foto saat ini dengan tombol "Ganti Foto" dan "Hapus Foto", bantuan "JPG, PNG, atau WebP. Maksimal 2 MB."
   - "Urutan Tampil" `*` terisi "2" dengan bantuan "Bilangan bulat 0–9999."
   - "Status Aktif" berupa toggle dalam keadaan nonaktif dengan label "Aktifkan testimoni".
3. Tombol "Perbarui" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Nama": "Nama maksimal 255 karakter." dengan garis tepi merah.

Jangan menambahkan pratinjau beranda, riwayat perubahan, atau field lain di luar PRD. Responsif: satu kolom di mobile, pratinjau foto proporsional, toggle dan tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 31. Tautan Situs — Daftar

Rancang halaman **Daftar Tautan Situs Admin** untuk Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E`, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs (aktif), Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Header halaman: judul "Tautan Situs", pengantar "Kelola tautan yang tampil di footer, grup, dan urutannya.", tombol "+ Tambah Tautan".
2. Tabel dalam kartu putih dengan wrapper scroll horizontal: kolom "Urutan", "Tautan" (label dan URL dalam teks kecil), "Grup", "Status" ("Aktif" atau "Nonaktif"), dan "Aksi" ("Ubah", "Hapus").
3. Contoh baris: 1 "Portal Akademik" / "https://akademik.universitasjarakjauh.ac.id" / "Layanan Akademik" / "Aktif"; 2 "Perpustakaan Digital" / "/layanan/perpustakaan" / "Layanan Akademik" / "Aktif"; 3 "Panduan Mahasiswa Baru" / "/halaman/panduan-mahasiswa-baru" / "Informasi" / "Nonaktif".
4. Dialog konfirmasi hapus: "Hapus tautan ini?" dengan penjelasan "Tautan akan dihapus dari footer. Tindakan ini tidak dapat dibatalkan." serta tombol "Batal" dan "Hapus". Jika grup kosong, tampilkan tanda "—" pada kolom Grup.
5. State kosong: "Belum ada tautan situs." dengan teks "Tambahkan tautan untuk ditampilkan di footer." dan tombol "+ Tambah Tautan".

Jangan menambahkan filter, pencarian, aksi massal, atau paginasi. Responsif: tabel dapat digulir horizontal di dalam kartu tanpa membuat halaman melebar pada 360 px, 768 px, dan 1280 px.

---

## 32. Tautan Situs — Tambah

Rancang halaman **Tambah Tautan Situs** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs (aktif), Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Tautan Situs", judul "Tambah Tautan Situs", pengantar "Tambahkan tautan baru untuk footer situs publik."
2. Form dalam kartu putih dengan field wajib bertanda `*`:
   - "Label" `*` dengan placeholder "Contoh: Portal Akademik" dan bantuan "Maksimal 255 karakter."
   - "URL" `*` dengan placeholder "https://akademik.universitasjarakjauh.ac.id" dan bantuan "Gunakan URL http:// atau https:// yang valid, atau path internal yang diawali / (bukan //). Maksimal 2048 karakter."
   - "Grup (opsional)" dengan placeholder "Layanan Akademik" dan bantuan "Maksimal 100 karakter. Tautan dengan grup sama akan dikelompokkan di footer."
   - "Urutan Tampil" `*` berupa input angka terisi "1" dengan bantuan "Bilangan bulat 0–9999."
   - "Status Aktif" berupa toggle aktif dengan label "Aktifkan tautan" dan bantuan "Tautan nonaktif tidak tampil di footer."
3. Tombol "Simpan" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "URL": "URL tidak valid. Gunakan alamat http:// atau https:// atau path internal yang diawali /." dengan garis tepi merah.

Jangan menambahkan ikon, target buka tab baru, atau pengaturan lain di luar PRD. Responsif: satu kolom di mobile, toggle dan tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 33. Tautan Situs — Ubah

Rancang halaman **Ubah Tautan Situs** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs (aktif), Kategori FAQ, FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Tautan Situs", judul "Ubah Tautan Situs", pengantar "Perbarui tautan footer, grup, status aktif, dan urutannya."
2. Form dalam kartu putih:
   - "Label" `*` terisi "Perpustakaan Digital".
   - "URL" `*` terisi "/layanan/perpustakaan" dengan bantuan "URL http:// atau https:// yang valid, atau path internal yang diawali / (bukan //)."
   - "Grup (opsional)" terisi "Layanan Akademik".
   - "Urutan Tampil" `*` terisi "2" dengan bantuan "Bilangan bulat 0–9999."
   - "Status Aktif" berupa toggle dalam keadaan aktif dengan label "Aktifkan tautan".
3. Tombol "Perbarui" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Label": "Label wajib diisi." dengan garis tepi merah.

Jangan menambahkan pratinjau footer, riwayat perubahan, atau field lain di luar PRD. Responsif: satu kolom di mobile, toggle dan tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 34. Kategori FAQ — Daftar

Rancang halaman **Daftar Kategori FAQ Admin** untuk Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E`, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ (aktif), FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Header halaman: judul "Kategori FAQ", pengantar "Kelola kategori untuk mengelompokkan pertanyaan di Pusat Bantuan.", tombol "+ Tambah Kategori".
2. Banner error contoh di atas tabel: "Kategori tidak dapat dihapus karena masih memiliki 3 FAQ. Pindahkan atau hapus FAQ tersebut terlebih dahulu." dengan ikon peringatan dan warna bahaya. Sertakan juga contoh banner sukses: "Kategori berhasil dihapus."
3. Tabel dalam kartu putih dengan wrapper scroll horizontal: kolom "Urutan", "Kategori" (nama dan slug kecil), "Jumlah FAQ" (contoh: "3 FAQ", "2 FAQ", "0 FAQ"), dan "Aksi" ("Ubah", "Hapus").
4. Contoh baris sesuai urutan: 1 "Akademik" / "akademik" / "3 FAQ"; 2 "Administrasi" / "administrasi" / "2 FAQ"; 3 "Layanan Portal" / "layanan-portal" / "0 FAQ"; 4 "Keuangan" / "keuangan" / "1 FAQ".
5. Dialog konfirmasi hapus: "Hapus kategori ini?" dengan penjelasan "Kategori hanya dapat dihapus jika tidak memiliki FAQ." serta tombol "Batal" dan "Hapus".
6. State kosong: "Belum ada kategori FAQ." dengan teks "Tambahkan kategori untuk mulai mengelompokkan FAQ." dan tombol "+ Tambah Kategori".

Jangan menambahkan pemindahan FAQ massal, cascade delete, pencarian, filter, atau paginasi. Responsif: tabel dapat digulir horizontal di dalam kartu tanpa membuat halaman melebar pada 360 px, 768 px, dan 1280 px; banner error tetap terbaca di mobile.

---

## 35. Kategori FAQ — Tambah

Rancang halaman **Tambah Kategori FAQ** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ (aktif), FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Kategori FAQ", judul "Tambah Kategori FAQ", pengantar "Buat kategori baru untuk mengelompokkan pertanyaan di Pusat Bantuan."
2. Form dalam kartu putih dengan field wajib bertanda `*`:
   - "Nama Kategori" `*` dengan placeholder "Contoh: Akademik" dan bantuan "Maksimal 255 karakter."
   - "Slug" `*` dengan placeholder "akademik" dan bantuan "Gunakan huruf kecil, angka, dan tanda hubung. Harus unik."
   - "Deskripsi (opsional)" berupa textarea dengan placeholder "Pertanyaan seputar KRS, cuti akademik, dan kegiatan belajar." dan bantuan "Maksimal 500 karakter."
   - "Urutan Tampil" `*` berupa input angka terisi "1" dengan bantuan "Bilangan bulat 0–9999. Angka lebih kecil tampil lebih dahulu."
3. Tombol "Simpan" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Nama Kategori": "Nama kategori wajib diisi." dengan garis tepi merah.

Jangan menambahkan warna kategori, ikon, atau pengaturan tampilan lain. Responsif: satu kolom di mobile, tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 36. Kategori FAQ — Ubah

Rancang halaman **Ubah Kategori FAQ** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ (aktif), FAQ; topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke Kategori FAQ", judul "Ubah Kategori FAQ", pengantar "Perbarui nama, deskripsi, slug, dan urutan kategori."
2. Form dalam kartu putih:
   - "Nama Kategori" `*` terisi "Administrasi".
   - "Slug" `*` terisi "administrasi" dengan bantuan "Harus unik."
   - "Deskripsi (opsional)" terisi "Pertanyaan seputar dokumen akademik, legalisir, dan layanan administrasi mahasiswa."
   - "Urutan Tampil" `*` terisi "2" dengan bantuan "Bilangan bulat 0–9999."
3. Tombol "Perbarui" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Slug": "Slug sudah digunakan. Gunakan slug lain." dengan garis tepi merah.

Jangan menampilkan daftar FAQ di dalam form atau tombol hapus pada halaman ubah. Responsif: satu kolom di mobile, tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 37. FAQ — Daftar

Rancang halaman **Daftar FAQ Admin** untuk Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E`, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ (aktif); topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Header halaman: judul "FAQ", pengantar "Kelola pertanyaan, jawaban, kategori, urutan, dan status terbit FAQ.", tombol "+ Tambah FAQ".
2. Tabel dalam kartu putih dengan wrapper scroll horizontal: kolom "Urutan", "Pertanyaan" (pertanyaan dan potongan jawaban kecil), "Kategori", "Status" ("Terbit" atau "Draf"), dan "Aksi" ("Ubah", "Hapus").
3. Contoh baris: urutan 1 "Bagaimana cara mengisi KRS?" / kategori "Akademik" / "Terbit"; urutan 2 "Kapan batas akhir pengisian KRS?" / kategori "Akademik" / "Draf"; urutan 1 "Bagaimana cara mengajukan cuti akademik?" / kategori "Administrasi" / "Terbit".
4. Dialog konfirmasi hapus: "Hapus FAQ ini?" dengan penjelasan "FAQ akan dihapus permanen. Tindakan ini tidak dapat dibatalkan." serta tombol "Batal" dan "Hapus".
5. State kosong: "Belum ada FAQ." dengan teks "Tambahkan pertanyaan pertama untuk Pusat Bantuan." dan tombol "+ Tambah FAQ".

Jangan menambahkan pencarian, filter kategori, aksi massal, atau paginasi di panel admin. Responsif: tabel dapat digulir horizontal di dalam kartu tanpa membuat halaman melebar pada 360 px, 768 px, dan 1280 px.

---

## 38. FAQ — Tambah

Rancang halaman **Tambah FAQ** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ (aktif); topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke FAQ", judul "Tambah FAQ", pengantar "Tambahkan pertanyaan baru untuk ditampilkan di Pusat Bantuan."
2. Form dalam kartu putih dengan field wajib bertanda `*`:
   - "Kategori" `*` berupa select dengan placeholder "Pilih kategori", bantuan "Kategori wajib dipilih." dan contoh pilihan "Akademik", "Administrasi", "Layanan Portal", "Keuangan".
   - "Pertanyaan" `*` berupa input teks dengan placeholder "Contoh: Bagaimana cara mengisi KRS?" dan bantuan "Maksimal 500 karakter."
   - "Jawaban" `*` berupa textarea tinggi dengan contoh "Masuk ke portal akademik, pilih menu KRS, lalu pilih mata kuliah sesuai jadwal. Pastikan total SKS sesuai batas yang ditentukan."
   - "Urutan Tampil" `*` berupa input angka terisi "1" dengan bantuan "Bilangan bulat 0–9999. Urutan berlaku di dalam kategori."
   - "Status" `*` berupa pilihan "Draf" dan "Terbit", dengan "Draf" terpilih.
3. Tombol "Simpan" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Kategori": "Kategori wajib dipilih." dengan garis tepi merah.

Jangan menambahkan tag, lampiran, umpan balik, atau pengaturan lain di luar PRD. Responsif: satu kolom di mobile, textarea nyaman digunakan, tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.

---

## 39. FAQ — Ubah

Rancang halaman **Ubah FAQ** untuk panel Admin Portal Web Universitas Jarak Jauh. Gunakan palet biru tua `#0B2545`, teal `#0F766E` untuk tombol utama, aksen kuning `#F59E0B` secukupnya, dan netral slate; font Plus Jakarta Sans untuk heading/tombol dan Inter untuk isi.

Kerangka admin: sidebar kiri biru tua dengan wordmark "Panel Admin UJJ" dan menu Dasbor, Berita, Halaman, Program Studi, Fasilitas, Hero Slide, Testimoni, Tautan Situs, Kategori FAQ, FAQ (aktif); topbar putih berisi "Admin UJJ" dan tombol "Keluar". Di mobile, sidebar menjadi drawer.

Susunan konten:
1. Tautan "Kembali ke FAQ", judul "Ubah FAQ", pengantar "Perbarui pertanyaan, jawaban, kategori, urutan, dan status terbit."
2. Form dalam kartu putih:
   - "Kategori" `*` berupa select yang memilih "Akademik".
   - "Pertanyaan" `*` terisi "Kapan batas akhir pengisian KRS?" dengan bantuan "Maksimal 500 karakter."
   - "Jawaban" `*` terisi "Pengisian KRS dibuka sesuai kalender akademik dan ditutup pada akhir masa pengisian. Periksa pengumuman terbaru di portal akademik untuk tanggal pasti."
   - "Urutan Tampil" `*` terisi "2" dengan bantuan "Bilangan bulat 0–9999."
   - "Status" `*` memilih "Draf" dengan bantuan "FAQ draf tidak tampil di Pusat Bantuan.".
3. Tombol "Perbarui" dan tombol sekunder "Batal".
4. Tampilkan contoh error pada field "Pertanyaan": "Pertanyaan wajib diisi." dengan garis tepi merah.

Jangan menambahkan riwayat perubahan, pratinjau accordion, atau field di luar PRD. Responsif: satu kolom di mobile, textarea nyaman digunakan, tombol mudah disentuh, dan tidak ada horizontal scroll pada 360 px, 768 px, dan 1280 px.
