<?php

namespace App\Support;

/**
 * Data contoh tahap Praktikum 7 (belum menggunakan database).
 *
 * Struktur data mengikuti kolom pada docs/PRD.md agar mudah dipindahkan
 * ke model Eloquent pada tahap berikutnya.
 */
class DataContoh
{
    public static function heroSlides(): array
    {
        return self::urutkan(array_filter(
            self::semuaHeroSlides(),
            fn (array $slide) => $slide['is_active'] === true
        ));
    }

    public static function testimonials(): array
    {
        return self::urutkan(array_filter(
            self::semuaTestimonials(),
            fn (array $testimonial) => $testimonial['is_active'] === true
        ));
    }

    public static function siteLinks(): array
    {
        return self::urutkan(array_filter(
            self::semuaSiteLinks(),
            fn (array $link) => $link['is_active'] === true
        ));
    }

    public static function posts(): array
    {
        $posts = array_values(array_filter(
            self::semuaPosts(),
            fn (array $post) => $post['status'] === 'published'
        ));

        usort($posts, fn (array $a, array $b) => [$b['published_at'], $b['id']] <=> [$a['published_at'], $a['id']]);

        return $posts;
    }

    public static function postBySlug(string $slug): ?array
    {
        foreach (self::posts() as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }

    public static function pageBySlug(string $slug): ?array
    {
        foreach (self::semuaPages() as $page) {
            if ($page['slug'] === $slug && $page['status'] === 'published') {
                return $page;
            }
        }

        return null;
    }

    public static function studyPrograms(): array
    {
        return self::urutkan(array_filter(
            self::semuaStudyPrograms(),
            fn (array $program) => $program['status'] === 'published'
        ));
    }

    public static function studyProgramBySlug(string $slug): ?array
    {
        foreach (self::studyPrograms() as $program) {
            if ($program['slug'] === $slug) {
                return $program;
            }
        }

        return null;
    }

    public static function facilities(): array
    {
        return self::urutkan(array_filter(
            self::semuaFacilities(),
            fn (array $facility) => $facility['is_active'] === true
        ));
    }

    public static function facilityBySlug(string $slug): ?array
    {
        foreach (self::facilities() as $facility) {
            if ($facility['slug'] === $slug) {
                return $facility;
            }
        }

        return null;
    }

    public static function faqCategories(): array
    {
        return self::urutkan(self::semuaFaqCategories());
    }

    public static function publishedFaqs(): array
    {
        return self::urutkan(array_filter(
            self::semuaFaqs(),
            fn (array $faq) => $faq['status'] === 'published'
        ));
    }

    /**
     * Kategori publik: hanya kategori yang memiliki minimal satu FAQ terbit.
     */
    public static function publicFaqCategories(): array
    {
        $publishedFaqs = self::publishedFaqs();

        return array_values(array_filter(
            self::faqCategories(),
            fn (array $category) => count(array_filter(
                $publishedFaqs,
                fn (array $faq) => $faq['faq_category_id'] === $category['id']
            )) > 0
        ));
    }

    /**
     * Pencarian sebagian, tidak membedakan huruf besar/kecil pada pertanyaan atau jawaban.
     * Karakter wildcard seperti % dan _ dicari secara harfiah (bukan wildcard SQL).
     */
    public static function cocokKataKunci(array $faq, string $kataKunci): bool
    {
        $kunci = mb_strtolower(trim($kataKunci));

        if ($kunci === '') {
            return true;
        }

        $teks = mb_strtolower($faq['question'].' '.$faq['answer']);

        return str_contains($teks, $kunci);
    }

    private static function urutkan(array $items): array
    {
        $items = array_values($items);

        usort($items, fn (array $a, array $b) => [$a['sort_order'], $a['id']] <=> [$b['sort_order'], $b['id']]);

        return $items;
    }

    /* ------------------------------------------------------------------
     * Akses data contoh untuk panel admin (termasuk draf/nonaktif).
     * ------------------------------------------------------------------ */

    public static function adminPosts(): array
    {
        return self::semuaPosts();
    }

    public static function adminPages(): array
    {
        return self::semuaPages();
    }

    public static function adminStudyPrograms(): array
    {
        return self::urutkan(self::semuaStudyPrograms());
    }

    public static function adminFacilities(): array
    {
        return self::urutkan(self::semuaFacilities());
    }

    public static function adminHeroSlides(): array
    {
        return self::urutkan(self::semuaHeroSlides());
    }

    public static function adminTestimonials(): array
    {
        return self::urutkan(self::semuaTestimonials());
    }

    public static function adminSiteLinks(): array
    {
        return self::urutkan(self::semuaSiteLinks());
    }

    public static function adminFaqCategories(): array
    {
        return self::urutkan(self::semuaFaqCategories());
    }

    public static function adminFaqs(): array
    {
        return self::urutkan(self::semuaFaqs());
    }

    public static function findPost(int $id): ?array
    {
        return self::cariBerdasarkanId(self::semuaPosts(), $id);
    }

    public static function findPage(int $id): ?array
    {
        return self::cariBerdasarkanId(self::semuaPages(), $id);
    }

    public static function findStudyProgram(int $id): ?array
    {
        return self::cariBerdasarkanId(self::semuaStudyPrograms(), $id);
    }

    public static function findFacility(int $id): ?array
    {
        return self::cariBerdasarkanId(self::semuaFacilities(), $id);
    }

    public static function findHeroSlide(int $id): ?array
    {
        return self::cariBerdasarkanId(self::semuaHeroSlides(), $id);
    }

    public static function findTestimonial(int $id): ?array
    {
        return self::cariBerdasarkanId(self::semuaTestimonials(), $id);
    }

    public static function findSiteLink(int $id): ?array
    {
        return self::cariBerdasarkanId(self::semuaSiteLinks(), $id);
    }

    public static function findFaqCategory(int $id): ?array
    {
        return self::cariBerdasarkanId(self::semuaFaqCategories(), $id);
    }

    public static function findFaq(int $id): ?array
    {
        return self::cariBerdasarkanId(self::semuaFaqs(), $id);
    }

    public static function faqCountByCategory(int $categoryId): int
    {
        return count(array_filter(
            self::semuaFaqs(),
            fn (array $faq) => $faq['faq_category_id'] === $categoryId
        ));
    }

    private static function cariBerdasarkanId(array $items, int $id): ?array
    {
        foreach ($items as $item) {
            if ($item['id'] === $id) {
                return $item;
            }
        }

        return null;
    }

    private static function semuaHeroSlides(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Belajar Tanpa Batas, Raih Masa Depan',
                'subtitle' => 'Program studi daring yang dirancang untuk membantu Anda berkembang dari mana saja.',
                'image' => '/images/hero_slide_1.jpg',
                'cta_label' => 'Jelajahi Program Studi',
                'cta_url' => '/program-studi',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'title' => 'Kampus yang Terhubung dengan Anda',
                'subtitle' => 'Layanan akademik dan komunitas belajar dalam satu portal.',
                'image' => '/images/hero_slide_2.jpg',
                'cta_label' => 'Kunjungi Pusat Bantuan',
                'cta_url' => '/bantuan',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'title' => 'Slide Contoh Nonaktif',
                'subtitle' => 'Slide ini tidak boleh tampil di beranda.',
                'image' => '/images/hero_slide_1.jpg',
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 3,
                'is_active' => false,
            ],
        ];
    }

    private static function semuaTestimonials(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Rina Kartika',
                'role_affiliation' => 'Alumni Sistem Informasi',
                'quote' => 'Kuliah daring membuat saya bisa tetap bekerja sambil menyelesaikan studi. Dosen dan layanan akademik sangat membantu.',
                'photo' => '/images/avatar_rina.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Dimas Prasetyo',
                'role_affiliation' => 'Mahasiswa Manajemen',
                'quote' => 'Materi mudah diakses dan jadwal belajar lebih fleksibel.',
                'photo' => '/images/avatar_dimas.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'name' => 'Testimoni Nonaktif',
                'role_affiliation' => 'Contoh Data',
                'quote' => 'Testimoni ini tidak boleh tampil di beranda.',
                'photo' => null,
                'sort_order' => 3,
                'is_active' => false,
            ],
        ];
    }

    private static function semuaSiteLinks(): array
    {
        return [
            [
                'id' => 1,
                'label' => 'Portal Akademik',
                'url' => '/halaman/portal-akademik',
                'group_name' => 'Layanan Akademik',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'label' => 'Perpustakaan Digital',
                'url' => '/halaman/perpustakaan-digital',
                'group_name' => 'Layanan Akademik',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'label' => 'Panduan Mahasiswa Baru',
                'url' => '/halaman/panduan-mahasiswa-baru',
                'group_name' => 'Informasi',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'id' => 4,
                'label' => 'Tautan Nonaktif',
                'url' => '/halaman/tautan-nonaktif',
                'group_name' => 'Informasi',
                'sort_order' => 4,
                'is_active' => false,
            ],
        ];
    }

    private static function semuaPosts(): array
    {
        return [
            [
                'id' => 1,
                'user_id' => 1,
                'title' => 'Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka',
                'slug' => 'pendaftaran-semester-ganjil-2026-2027',
                'excerpt' => 'Pendaftaran dibuka mulai 1 Juli hingga 15 Agustus 2026 melalui portal akademik.',
                'body' => "Universitas Jarak Jauh membuka pendaftaran mahasiswa baru untuk Semester Ganjil 2026/2027 mulai 1 Juli hingga 15 Agustus 2026.\n\nSeluruh tahapan pendaftaran dilakukan secara terpadu melalui portal akademik resmi Universitas Jarak Jauh sehingga calon mahasiswa dari berbagai daerah di Indonesia dapat mendaftar tanpa harus datang langsung ke kampus.\n\nCalon pendaftar diminta menyiapkan serta mengunggah seluruh dokumen persyaratan dalam format digital sesuai ketentuan yang berlaku pada program studi pilihan masing-masing. Pastikan berkas terbaca dengan jelas sebelum dikirimkan untuk mempercepat proses verifikasi administrasi.\n\nInformasi lengkap mengenai rincian jadwal seleksi, batas akhir unggah berkas, serta pengumuman hasil verifikasi dapat dilihat secara berkala di halaman pengumuman portal akademik.",
                'cover_image' => '/images/berita_pendaftaran.jpg',
                'status' => 'published',
                'published_at' => '2026-07-01 09:00:00',
            ],
            [
                'id' => 2,
                'user_id' => 1,
                'title' => 'Workshop Karier Digital untuk Mahasiswa Daring',
                'slug' => 'workshop-karier-digital-untuk-mahasiswa-daring',
                'excerpt' => 'Mahasiswa mengikuti pelatihan penyusunan portofolio dan wawancara kerja secara daring.',
                'body' => "Mahasiswa Universitas Jarak Jauh mengikuti Workshop Karier Digital yang diselenggarakan secara daring pada 24 Juni 2026.\n\nKegiatan ini membekali peserta dengan keterampilan menyusun portofolio digital, menuliskan pengalaman organisasi, serta mempersiapkan diri menghadapi wawancara kerja.\n\nPeserta juga mendapatkan pendampingan untuk memanfaatkan jaringan profesional secara bijak dan membangun jejak digital yang positif.",
                'cover_image' => '/images/berita_workshop.jpg',
                'status' => 'published',
                'published_at' => '2026-06-24 10:00:00',
            ],
            [
                'id' => 3,
                'user_id' => 1,
                'title' => 'Perpustakaan Digital Menambah Koleksi Jurnal Terbaru',
                'slug' => 'perpustakaan-digital-menambah-koleksi-jurnal-terbaru',
                'excerpt' => 'Koleksi jurnal bidang teknologi dan manajemen kini dapat diakses mahasiswa.',
                'body' => "Perpustakaan Digital Universitas Jarak Jauh menambah koleksi jurnal terbaru di bidang teknologi informasi, pendidikan, dan manajemen.\n\nMahasiswa dapat mengakses koleksi tersebut kapan saja melalui akun portal akademik masing-masing.\n\nPenambahan koleksi ini diharapkan dapat mendukung kegiatan belajar mandiri dan penyusunan tugas akhir mahasiswa.",
                'cover_image' => null,
                'status' => 'published',
                'published_at' => '2026-06-12 08:00:00',
            ],
            [
                'id' => 4,
                'user_id' => 1,
                'title' => 'Panduan Registrasi Semester Baru',
                'slug' => 'panduan-registrasi-semester-baru',
                'excerpt' => 'Draf panduan registrasi semester baru.',
                'body' => 'Konten ini masih berstatus draf dan tidak boleh tampil di halaman publik.',
                'cover_image' => null,
                'status' => 'draft',
                'published_at' => null,
            ],
        ];
    }

    private static function semuaPages(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Portal Akademik',
                'slug' => 'portal-akademik',
                'body' => "Portal Akademik adalah layanan terpadu bagi mahasiswa Universitas Jarak Jauh untuk mengelola kegiatan akademik secara daring.\n\nMelalui portal ini mahasiswa dapat mengisi KRS, melihat jadwal kuliah, mengunduh materi belajar, memantau nilai, serta mengajukan layanan administrasi akademik.\n\nGunakan akun yang telah diberikan oleh program studi dan jaga kerahasiaan kata sandi Anda.",
                'meta_title' => 'Portal Akademik — Universitas Jarak Jauh',
                'meta_description' => 'Layanan akademik daring mahasiswa Universitas Jarak Jauh untuk KRS, jadwal kuliah, materi, dan layanan administrasi.',
                'status' => 'published',
            ],
            [
                'id' => 2,
                'title' => 'Perpustakaan Digital',
                'slug' => 'perpustakaan-digital',
                'body' => "Perpustakaan Digital Universitas Jarak Jauh menyediakan akses koleksi buku, jurnal, dan bahan belajar elektronik yang dapat dibaca dari mana saja.\n\nKoleksi terus diperbarui sesuai kebutuhan program studi dan dapat diakses menggunakan akun portal akademik mahasiswa.\n\nPastikan Anda mematuhi ketentuan penggunaan koleksi digital dan mencantumkan sumber dengan benar dalam setiap karya akademik.",
                'meta_title' => 'Perpustakaan Digital — Universitas Jarak Jauh',
                'meta_description' => 'Akses koleksi buku dan jurnal digital untuk mahasiswa Universitas Jarak Jauh.',
                'status' => 'published',
            ],
            [
                'id' => 3,
                'title' => 'Panduan Mahasiswa Baru',
                'slug' => 'panduan-mahasiswa-baru',
                'body' => "Selamat bergabung sebagai mahasiswa Universitas Jarak Jauh. Panduan ini membantu Anda memahami alur pembelajaran daring sejak semester pertama.\n\nPada awal semester, lengkapi data diri, aktifkan akun portal akademik, dan ikuti orientasi belajar daring yang dijadwalkan program studi.\n\nSimpan kontak layanan administrasi program studi Anda agar dapat menghubungi pihak terkait apabila mengalami kendala akademik.",
                'meta_title' => 'Panduan Mahasiswa Baru — Universitas Jarak Jauh',
                'meta_description' => 'Langkah awal menjadi mahasiswa baru Universitas Jarak Jauh: aktivasi akun, orientasi, dan layanan administrasi.',
                'status' => 'published',
            ],
            [
                'id' => 4,
                'title' => 'Kebijakan Privasi',
                'slug' => 'kebijakan-privasi',
                'body' => 'Halaman ini masih berstatus draf dan tidak boleh diakses publik.',
                'meta_title' => null,
                'meta_description' => null,
                'status' => 'draft',
            ],
        ];
    }

    private static function semuaStudyPrograms(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Sistem Informasi',
                'slug' => 'sistem-informasi',
                'description' => 'Mempelajari perancangan, pengelolaan, dan pemanfaatan sistem informasi untuk kebutuhan organisasi.',
                'image' => '/images/prodi_si.jpg',
                'status' => 'published',
                'sort_order' => 1,
            ],
            [
                'id' => 2,
                'name' => 'Manajemen',
                'slug' => 'manajemen',
                'description' => 'Membekali mahasiswa dengan kemampuan mengelola organisasi, keuangan, dan pemasaran secara strategis.',
                'image' => '/images/prodi_manajemen.jpg',
                'status' => 'published',
                'sort_order' => 2,
            ],
            [
                'id' => 3,
                'name' => 'Pendidikan Guru Sekolah Dasar',
                'slug' => 'pendidikan-guru-sekolah-dasar',
                'description' => 'Menyiapkan pendidik yang mampu merancang pembelajaran kreatif dan inklusif.',
                'image' => null,
                'status' => 'published',
                'sort_order' => 3,
            ],
            [
                'id' => 4,
                'name' => 'Program Studi Draf',
                'slug' => 'program-studi-draf',
                'description' => 'Program studi ini masih berstatus draf dan tidak boleh tampil di halaman publik.',
                'image' => null,
                'status' => 'draft',
                'sort_order' => 4,
            ],
        ];
    }

    private static function semuaFacilities(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Perpustakaan Digital',
                'slug' => 'perpustakaan-digital',
                'description' => 'Koleksi buku, jurnal, dan bahan belajar elektronik yang dapat diakses kapan saja oleh mahasiswa.',
                'image' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Laboratorium Komputer Virtual',
                'slug' => 'laboratorium-komputer-virtual',
                'description' => 'Lingkungan praktikum daring untuk latihan pemrograman, basis data, dan analisis data.',
                'image' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'name' => 'Ruang Diskusi Daring',
                'slug' => 'ruang-diskusi-daring',
                'description' => 'Ruang kolaborasi virtual untuk diskusi kelompok, bimbingan tugas, dan konsultasi akademik.',
                'image' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'id' => 4,
                'name' => 'Fasilitas Nonaktif',
                'slug' => 'fasilitas-nonaktif',
                'description' => 'Fasilitas ini nonaktif dan tidak boleh tampil di halaman publik.',
                'image' => null,
                'sort_order' => 4,
                'is_active' => false,
            ],
        ];
    }

    private static function semuaFaqCategories(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Akademik',
                'slug' => 'akademik',
                'description' => 'Pertanyaan seputar KRS, cuti akademik, dan kegiatan belajar.',
                'sort_order' => 1,
            ],
            [
                'id' => 2,
                'name' => 'Administrasi',
                'slug' => 'administrasi',
                'description' => 'Informasi surat keterangan mahasiswa, transkrip nilai, dan pembaruan data.',
                'sort_order' => 2,
            ],
            [
                'id' => 3,
                'name' => 'Layanan Portal',
                'slug' => 'layanan-portal',
                'description' => 'Panduan akses akun mahasiswa, materi kuliah daring, dan kendala teknis.',
                'sort_order' => 3,
            ],
            [
                'id' => 4,
                'name' => 'Keuangan',
                'slug' => 'keuangan',
                'description' => 'Penjelasan jadwal pembayaran biaya kuliah dan konfirmasi tagihan.',
                'sort_order' => 4,
            ],
            [
                'id' => 5,
                'name' => 'Kemahasiswaan',
                'slug' => 'kemahasiswaan',
                'description' => 'Kegiatan organisasi dan pengembangan diri mahasiswa.',
                'sort_order' => 5,
            ],
        ];
    }

    private static function semuaFaqs(): array
    {
        return [
            [
                'id' => 1,
                'faq_category_id' => 1,
                'question' => 'Bagaimana cara mengisi KRS?',
                'answer' => 'Masuk ke portal akademik, pilih menu KRS, lalu pilih mata kuliah sesuai jadwal. Pastikan total SKS sesuai batas yang ditentukan.',
                'sort_order' => 1,
                'status' => 'published',
            ],
            [
                'id' => 2,
                'faq_category_id' => 1,
                'question' => 'Bagaimana cara mengajukan cuti akademik?',
                'answer' => 'Ajukan permohonan melalui portal akademik dan unggah dokumen pendukung. Permohonan akan ditinjau oleh program studi.',
                'sort_order' => 2,
                'status' => 'published',
            ],
            [
                'id' => 3,
                'faq_category_id' => 1,
                'question' => 'Berapa batas maksimal SKS per semester?',
                'answer' => 'Batas maksimal SKS ditentukan oleh program studi berdasarkan capaian akademik mahasiswa pada semester sebelumnya.',
                'sort_order' => 3,
                'status' => 'published',
            ],
            [
                'id' => 4,
                'faq_category_id' => 1,
                'question' => 'Apakah cuti akademik memengaruhi masa studi?',
                'answer' => 'Jawaban draf ini tidak boleh tampil di Pusat Bantuan publik.',
                'sort_order' => 4,
                'status' => 'draft',
            ],
            [
                'id' => 5,
                'faq_category_id' => 2,
                'question' => 'Bagaimana cara mengajukan transkrip nilai sementara?',
                'answer' => 'Pilih menu Layanan Administrasi pada portal akademik, lalu ajukan permohonan transkrip digital. Dokumen akan diterbitkan dalam format PDF.',
                'sort_order' => 1,
                'status' => 'published',
            ],
            [
                'id' => 9,
                'faq_category_id' => 2,
                'question' => 'Bagaimana cara mengajukan surat keterangan aktif kuliah?',
                'answer' => 'Ajukan permohonan melalui menu Layanan Administrasi pada portal akademik. Surat keterangan aktif kuliah diterbitkan berdasarkan data KRS semester yang sedang berjalan.',
                'sort_order' => 2,
                'status' => 'published',
            ],
            [
                'id' => 6,
                'faq_category_id' => 3,
                'question' => 'Apa yang harus dilakukan jika lupa kata sandi portal akademik?',
                'answer' => 'Gunakan menu bantuan akses pada halaman masuk portal akademik atau hubungi layanan administrasi program studi Anda.',
                'sort_order' => 1,
                'status' => 'published',
            ],
            [
                'id' => 10,
                'faq_category_id' => 3,
                'question' => 'Mengapa menu KRS tidak muncul di portal akademik?',
                'answer' => 'Pastikan masa pengisian KRS sedang aktif dan seluruh tagihan semester sudah lunas. Jika menu tetap tidak muncul, hubungi layanan administrasi program studi Anda.',
                'sort_order' => 2,
                'status' => 'published',
            ],
            [
                'id' => 7,
                'faq_category_id' => 4,
                'question' => 'Kapan batas waktu pembayaran uang kuliah setiap semester?',
                'answer' => 'Jadwal pembayaran tercantum pada kalender akademik dan rincian tagihan di portal akademik sebelum masa pengisian KRS dimulai.',
                'sort_order' => 1,
                'status' => 'published',
            ],
            [
                'id' => 11,
                'faq_category_id' => 4,
                'question' => 'Bagaimana cara konfirmasi pembayaran biaya kuliah?',
                'answer' => 'Unggah bukti pembayaran melalui menu Keuangan di portal akademik. Pastikan status tagihan berubah lunas sebelum Anda mengisi KRS pada masa yang ditentukan.',
                'sort_order' => 2,
                'status' => 'published',
            ],
            [
                'id' => 8,
                'faq_category_id' => 5,
                'question' => 'Bagaimana cara bergabung dengan organisasi kemahasiswaan?',
                'answer' => 'Jawaban draf ini tidak boleh tampil di Pusat Bantuan publik.',
                'sort_order' => 1,
                'status' => 'draft',
            ],
        ];
    }
}
