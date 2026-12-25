<?php

namespace Tests\Feature;

use App\Support\DataContoh;
use Tests\TestCase;

class PortalPublikTest extends TestCase
{
    public function test_beranda_menampilkan_hero_testimoni_dan_tautan_aktif(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Belajar Tanpa Batas, Raih Masa Depan');
        $response->assertSee('Kampus yang Terhubung dengan Anda');
        $response->assertDontSee('Slide Contoh Nonaktif');
        $response->assertSee('Rina Kartika');
        $response->assertSee('Dimas Prasetyo');
        $response->assertDontSee('Testimoni Nonaktif');
        $response->assertSee('Portal Akademik');
        $response->assertSee('/halaman/portal-akademik');
        $response->assertSee('Panduan Mahasiswa Baru');
        $response->assertDontSee('Tautan Nonaktif');
        $response->assertDontSee('/admin');
    }

    public function test_berita_publik_hanya_menampilkan_status_published(): void
    {
        $this->get('/berita')
            ->assertOk()
            ->assertSeeInOrder([
                'Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka',
                'Workshop Karier Digital untuk Mahasiswa Daring',
                'Perpustakaan Digital Menambah Koleksi Jurnal Terbaru',
            ])
            ->assertDontSee('Panduan Registrasi Semester Baru');

        $this->get('/berita/pendaftaran-semester-ganjil-2026-2027')
            ->assertOk()
            ->assertSee('Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka')
            ->assertSee('1 Juli 2026');

        $this->get('/berita/workshop-karier-digital-untuk-mahasiswa-daring')
            ->assertOk()
            ->assertSee('Workshop Karier Digital untuk Mahasiswa Daring');

        $this->get('/berita/panduan-registrasi-semester-baru')->assertNotFound();
        $this->get('/berita/berita-tidak-dikenal')->assertNotFound();
    }

    public function test_program_studi_mengikuti_urutan_dan_hanya_terbit(): void
    {
        $this->get('/program-studi')
            ->assertOk()
            ->assertSeeInOrder([
                'Sistem Informasi',
                'Manajemen',
                'Pendidikan Guru Sekolah Dasar',
            ])
            ->assertDontSee('Program Studi Draf');

        $this->get('/program-studi/sistem-informasi')
            ->assertOk()
            ->assertSee('Sistem Informasi');

        $this->get('/program-studi/program-studi-draf')->assertNotFound();
        $this->get('/program-studi/tidak-ada')->assertNotFound();
    }

    public function test_fasilitas_hanya_menampilkan_yang_aktif(): void
    {
        $this->get('/fasilitas')
            ->assertOk()
            ->assertSeeInOrder([
                'Perpustakaan Digital',
                'Laboratorium Komputer Virtual',
                'Ruang Diskusi Daring',
            ])
            ->assertDontSee('Fasilitas Nonaktif');

        $this->get('/fasilitas/laboratorium-komputer-virtual')
            ->assertOk()
            ->assertSee('Laboratorium Komputer Virtual');

        $this->get('/fasilitas/fasilitas-nonaktif')->assertNotFound();
        $this->get('/fasilitas/tidak-ada')->assertNotFound();
    }

    public function test_halaman_statis_terbit_dan_meta_serta_404_untuk_draf(): void
    {
        $this->get('/halaman/portal-akademik')
            ->assertOk()
            ->assertSee('<title>Portal Akademik — Universitas Jarak Jauh</title>', false)
            ->assertSee('<meta name="description" content="Layanan akademik daring mahasiswa Universitas Jarak Jauh untuk KRS, jadwal kuliah, materi, dan layanan administrasi." />', false)
            ->assertSee('Portal Akademik adalah layanan terpadu');

        $this->get('/halaman/kebijakan-privasi')->assertNotFound();
        $this->get('/halaman/tidak-ada')->assertNotFound();
    }

    public function test_pusat_bantuan_menampilkan_kategori_dan_faq_terbit_dengan_accordion(): void
    {
        $response = $this->get('/bantuan');

        $response->assertOk();
        $response->assertSeeInOrder([
            'Akademik',
            'Administrasi',
            'Layanan Portal',
            'Keuangan',
        ]);
        $response->assertDontSee('Kemahasiswaan');
        $response->assertDontSee('Apakah cuti akademik memengaruhi masa studi?');
        $response->assertDontSee('Bagaimana cara bergabung dengan organisasi kemahasiswaan?');
        $response->assertDontSee('Jawaban draf ini tidak boleh tampil');

        $response->assertSee('x-data="{ open: false }"', false);
        $response->assertSee('x-on:click="open = !open"', false);
        $response->assertSee('aria-controls="faq-panel-1"', false);
        $response->assertSee('id="faq-panel-1"', false);
        $response->assertSee('x-show="open"', false);
        $response->assertSee('aria-expanded="false"', false);
    }

    public function test_pusat_bantuan_filter_kategori_dan_kategori_tidak_dikenal(): void
    {
        $this->get('/bantuan?kategori=akademik')
            ->assertOk()
            ->assertSee('Bagaimana cara mengisi KRS?')
            ->assertSee('Bagaimana cara mengajukan cuti akademik?')
            ->assertDontSee('Bagaimana cara mengajukan transkrip nilai sementara?')
            ->assertSee('name="kategori" value="akademik"', false);

        $fitur = $this->get('/bantuan?kategori=tidak-ada');
        $fitur->assertOk();
        $fitur->assertSee('Kategori tidak ditemukan');
        $fitur->assertSee('Reset Filter');
        $fitur->assertDontSee('Bagaimana cara mengisi KRS?');

        $this->get('/bantuan?kategori=kemahasiswaan')
            ->assertOk()
            ->assertSee('Kategori tidak ditemukan')
            ->assertDontSee('Bagaimana cara bergabung dengan organisasi kemahasiswaan?');
    }

    public function test_pusat_bantuan_pencarian_kata_kunci_dan_kombinasi_filter(): void
    {
        $this->get('/bantuan?q=transkrip')
            ->assertOk()
            ->assertSee('Bagaimana cara mengajukan transkrip nilai sementara?')
            ->assertDontSee('Bagaimana cara mengisi KRS?');

        // Pencarian juga mencakup kolom jawaban dan tidak membedakan huruf besar/kecil.
        $this->get('/bantuan?q=pdf')
            ->assertOk()
            ->assertSee('Bagaimana cara mengajukan transkrip nilai sementara?');

        $this->get('/bantuan?q=krs')
            ->assertOk()
            ->assertSee('Bagaimana cara mengisi KRS?')
            ->assertSee('value="krs"', false);

        // Kata kunci hanya spasi diperlakukan sebagai tanpa pencarian.
        $this->get('/bantuan?q=%20%20')
            ->assertOk()
            ->assertSee('Bagaimana cara mengisi KRS?')
            ->assertSee('Bagaimana cara mengajukan transkrip nilai sementara?');

        // Kombinasi kategori dan kata kunci (AND).
        $this->get('/bantuan?kategori=akademik&q=cuti')
            ->assertOk()
            ->assertSee('Bagaimana cara mengajukan cuti akademik?')
            ->assertDontSee('Bagaimana cara mengisi KRS?');

        $this->get('/bantuan?kategori=keuangan&q=cuti')
            ->assertOk()
            ->assertSee('FAQ tidak ditemukan')
            ->assertSee('Reset Filter');
    }

    public function test_setiap_kategori_publik_memiliki_minimal_dua_faq_terbit(): void
    {
        $categories = DataContoh::publicFaqCategories();

        $this->assertSame(
            ['Akademik', 'Administrasi', 'Layanan Portal', 'Keuangan'],
            array_column($categories, 'name')
        );

        $publishedFaqs = DataContoh::publishedFaqs();

        foreach ($categories as $category) {
            $jumlah = count(array_filter(
                $publishedFaqs,
                fn (array $faq) => $faq['faq_category_id'] === $category['id']
            ));

            $this->assertGreaterThanOrEqual(2, $jumlah, "Kategori {$category['name']} minimal memiliki 2 FAQ terbit.");

            $response = $this->get('/bantuan?kategori='.$category['slug']);
            $response->assertOk();
            $response->assertDontSee('Kategori tidak ditemukan');
            $response->assertDontSee('FAQ tidak ditemukan');
            $this->assertGreaterThanOrEqual(2, substr_count($response->getContent(), 'x-data="{ open: false }"'));
        }
    }

    public function test_pencarian_krs_tidak_peka_huruf_dan_mencakup_jawaban(): void
    {
        foreach (['KRS', 'krs', 'Krs'] as $kataKunci) {
            $response = $this->get('/bantuan?q='.$kataKunci);

            $response->assertOk();
            $response->assertSee('Bagaimana cara mengisi KRS?');
            $response->assertSee('Mengapa menu KRS tidak muncul di portal akademik?');
            $response->assertSee('Bagaimana cara mengajukan surat keterangan aktif kuliah?');
            $response->assertSee('Bagaimana cara konfirmasi pembayaran biaya kuliah?');
            $response->assertSee('value="'.$kataKunci.'"', false);
            $response->assertDontSee('Bagaimana cara mengajukan cuti akademik?');
        }
    }

    public function test_pencarian_dan_filter_kategori_digabung_untuk_krs(): void
    {
        $this->get('/bantuan?kategori=akademik&q=KRS')
            ->assertOk()
            ->assertSee('Bagaimana cara mengisi KRS?')
            ->assertDontSee('Mengapa menu KRS tidak muncul di portal akademik?')
            ->assertDontSee('Bagaimana cara mengajukan surat keterangan aktif kuliah?')
            ->assertSee('name="kategori" value="akademik"', false);

        $this->get('/bantuan?kategori=administrasi&q=KRS')
            ->assertOk()
            ->assertSee('Bagaimana cara mengajukan surat keterangan aktif kuliah?')
            ->assertDontSee('Bagaimana cara mengisi KRS?')
            ->assertDontSee('Mengapa menu KRS tidak muncul di portal akademik?')
            ->assertDontSee('Bagaimana cara mengajukan transkrip nilai sementara?');

        $this->get('/bantuan?kategori=layanan-portal&q=KRS')
            ->assertOk()
            ->assertSee('Mengapa menu KRS tidak muncul di portal akademik?')
            ->assertDontSee('Apa yang harus dilakukan jika lupa kata sandi portal akademik?');

        $this->get('/bantuan?kategori=keuangan&q=KRS')
            ->assertOk()
            ->assertSee('Kapan batas waktu pembayaran uang kuliah setiap semester?')
            ->assertSee('Bagaimana cara konfirmasi pembayaran biaya kuliah?')
            ->assertDontSee('Bagaimana cara mengajukan surat keterangan aktif kuliah?');

        $this->get('/bantuan?kategori=akademik&q=surat')
            ->assertOk()
            ->assertSee('FAQ tidak ditemukan')
            ->assertDontSee('Bagaimana cara mengajukan surat keterangan aktif kuliah?');
    }

    public function test_pusat_bantuan_tanpa_hasil_dan_wildcard_dicari_harfiah(): void
    {
        $this->get('/bantuan?q=tidak-akan-ditemukan')
            ->assertOk()
            ->assertSee('FAQ tidak ditemukan')
            ->assertSee('Reset Filter')
            ->assertDontSee('Bagaimana cara mengisi KRS?');

        // Karakter % tidak boleh berperan sebagai wildcard SQL.
        $this->get('/bantuan?q=%25')
            ->assertOk()
            ->assertSee('FAQ tidak ditemukan')
            ->assertDontSee('Bagaimana cara mengisi KRS?');

        $this->get('/bantuan?q=_')
            ->assertOk()
            ->assertSee('FAQ tidak ditemukan')
            ->assertDontSee('Bagaimana cara mengisi KRS?');
    }

    public function test_parameter_pencarian_di_escape_pada_output(): void
    {
        $response = $this->get('/bantuan?q=%3Cscript%3Ealert(1)%3C%2Fscript%3E');

        $response->assertOk();
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_rute_publik_hanya_menerima_get(): void
    {
        $this->post('/berita')->assertStatus(405);
        $this->post('/bantuan')->assertStatus(405);
        $this->post('/program-studi')->assertStatus(405);
        $this->delete('/fasilitas/perpustakaan-digital')->assertStatus(405);
        $this->put('/halaman/portal-akademik')->assertStatus(405);
        $this->get('/admin/login')->assertOk()->assertSee('Masuk Panel Admin');
    }
}
