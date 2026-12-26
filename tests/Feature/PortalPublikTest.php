<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use Database\Seeders\KontenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalPublikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(KontenSeeder::class);
    }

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

    public function test_urutan_berita_publik_memakai_published_at_menurun_lalu_id_menurun(): void
    {
        Post::query()->create([
            'user_id' => Post::query()->firstOrFail()->user_id,
            'title' => 'Berita Terbit Lebih Baru',
            'slug' => 'berita-terbit-lebih-baru',
            'excerpt' => 'Ringkasan.',
            'body' => 'Isi berita terbaru.',
            'status' => 'published',
            'published_at' => '2026-07-02 09:00:00',
        ]);

        $this->get('/berita')
            ->assertOk()
            ->assertSeeInOrder([
                'Berita Terbit Lebih Baru',
                'Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka',
                'Workshop Karier Digital untuk Mahasiswa Daring',
            ]);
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

    public function test_program_studi_dan_fasilitas_mengurutkan_sort_order_lalu_id(): void
    {
        StudyProgram::query()->create([
            'name' => 'Program Prioritas',
            'slug' => 'program-prioritas',
            'description' => 'Program dengan urutan paling awal.',
            'status' => 'published',
            'sort_order' => 0,
        ]);
        StudyProgram::query()->create([
            'name' => 'Program Prioritas Kedua',
            'slug' => 'program-prioritas-kedua',
            'description' => 'Program dengan urutan sama dan id lebih besar.',
            'status' => 'published',
            'sort_order' => 0,
        ]);

        Facility::query()->create([
            'name' => 'Fasilitas Prioritas',
            'slug' => 'fasilitas-prioritas',
            'description' => 'Fasilitas dengan urutan paling awal.',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->get('/program-studi')
            ->assertOk()
            ->assertSeeInOrder([
                'Program Prioritas',
                'Program Prioritas Kedua',
                'Sistem Informasi',
            ]);

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSeeInOrder([
                'Fasilitas Prioritas',
                'Perpustakaan Digital',
                'Laboratorium Komputer Virtual',
            ]);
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

        $this->get('/bantuan?q=pdf')
            ->assertOk()
            ->assertSee('Bagaimana cara mengajukan transkrip nilai sementara?');

        $this->get('/bantuan?q=krs')
            ->assertOk()
            ->assertSee('Bagaimana cara mengisi KRS?')
            ->assertSee('value="krs"', false);

        $this->get('/bantuan?q=%20%20')
            ->assertOk()
            ->assertSee('Bagaimana cara mengisi KRS?')
            ->assertSee('Bagaimana cara mengajukan transkrip nilai sementara?');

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
        $categories = FaqCategory::query()
            ->whereHas('faqs', fn ($query) => $query->where('status', 'published'))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $this->assertSame(
            ['Akademik', 'Administrasi', 'Layanan Portal', 'Keuangan'],
            $categories->pluck('name')->all()
        );

        foreach ($categories as $category) {
            $jumlah = $category->faqs()->where('status', 'published')->count();
            $this->assertGreaterThanOrEqual(2, $jumlah, "Kategori {$category->name} minimal memiliki 2 FAQ terbit.");

            $response = $this->get('/bantuan?kategori='.$category->slug);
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

        $this->get('/bantuan?q=%25')
            ->assertOk()
            ->assertSee('FAQ tidak ditemukan')
            ->assertDontSee('Bagaimana cara mengisi KRS?');

        $this->get('/bantuan?q=_')
            ->assertOk()
            ->assertSee('FAQ tidak ditemukan')
            ->assertDontSee('Bagaimana cara mengisi KRS?');
    }

    public function test_urutan_faq_mengikuti_sort_order_lalu_id_dan_hanya_terbit(): void
    {
        $category = FaqCategory::query()->where('slug', 'akademik')->firstOrFail();

        $pertama = Faq::query()->create([
            'faq_category_id' => $category->id,
            'question' => 'Pertanyaan Urutan Nol Pertama',
            'answer' => 'Jawaban pertama.',
            'sort_order' => 0,
            'status' => 'published',
        ]);
        Faq::query()->create([
            'faq_category_id' => $category->id,
            'question' => 'Pertanyaan Urutan Nol Kedua',
            'answer' => 'Jawaban kedua.',
            'sort_order' => 0,
            'status' => 'published',
        ]);
        Faq::query()->create([
            'faq_category_id' => $category->id,
            'question' => 'Pertanyaan Draf Urutan Nol',
            'answer' => 'Jawaban draf.',
            'sort_order' => 0,
            'status' => 'draft',
        ]);

        $response = $this->get('/bantuan?kategori=akademik')->assertOk();
        $response->assertSeeInOrder([
            'Pertanyaan Urutan Nol Pertama',
            'Pertanyaan Urutan Nol Kedua',
            'Bagaimana cara mengisi KRS?',
        ]);
        $response->assertDontSee('Pertanyaan Draf Urutan Nol');

        $this->assertNotNull($pertama->id);
    }

    public function test_parameter_pencarian_di_escape_pada_output(): void
    {
        $response = $this->get('/bantuan?q=%3Cscript%3Ealert(1)%3C%2Fscript%3E');

        $response->assertOk();
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_konten_publik_di_escape_sebagai_teks(): void
    {
        $post = Post::query()->create([
            'user_id' => Post::query()->firstOrFail()->user_id,
            'title' => 'Judul <script>alert("x")</script>',
            'slug' => 'uji-escape-html',
            'excerpt' => 'Ringkasan <b>aman</b>',
            'body' => 'Isi <img src=x onerror=alert(1)> berita.',
            'status' => 'published',
            'published_at' => '2026-07-03 08:00:00',
        ]);

        $this->get('/berita/'.$post->slug)
            ->assertOk()
            ->assertDontSee('<script>alert("x")</script>', false)
            ->assertSee('Judul &lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false);
    }

    public function test_state_kosong_pada_halaman_publik(): void
    {
        Post::query()->where('status', 'published')->delete();
        $this->get('/berita')
            ->assertOk()
            ->assertSee('Belum ada berita yang diterbitkan.');

        StudyProgram::query()->where('status', 'published')->delete();
        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('Belum ada program studi yang diterbitkan.');

        Facility::query()->where('is_active', true)->delete();
        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Belum ada fasilitas yang ditampilkan.');

        Faq::query()->delete();
        $this->get('/bantuan')
            ->assertOk()
            ->assertSee('Belum ada FAQ yang tersedia.');
    }

    public function test_konten_publik_tidak_menampilkan_tautan_admin(): void
    {
        foreach (['/', '/berita', '/program-studi', '/fasilitas', '/bantuan'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertDontSee('/admin');
        }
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
