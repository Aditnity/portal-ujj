<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\KontenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\Support\InteractsWithMedia;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use InteractsWithMedia;
    use RefreshDatabase;

    private User $admin;

    private string $adminPassword;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminPassword = Str::password(24);
        $this->admin = User::factory()->admin()->create([
            'email' => 'admin-'.Str::lower(Str::random(10)).'@contoh.test',
            'password' => $this->adminPassword,
        ]);

        $this->seed(KontenSeeder::class);
    }

    public function test_dashboard_admin_menampilkan_ringkasan_data(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dasbor')
            ->assertSee('Selamat datang kembali, Admin.')
            ->assertSee('4 konten')
            ->assertSee('3 terbit · 1 draf')
            ->assertSee('3 aktif · 1 nonaktif')
            ->assertSee('11 konten')
            ->assertSee('9 terbit · 2 draf')
            ->assertSee('Akses Cepat');
    }

    public function test_semua_halaman_daftar_admin_tampil_dengan_data(): void
    {
        $daftar = [
            '/admin/berita' => ['Berita', 'Panduan Registrasi Semester Baru', 'Draf', 'Tambah Berita'],
            '/admin/halaman' => ['Halaman', 'Kebijakan Privasi', 'Tambah Halaman'],
            '/admin/program-studi' => ['Program Studi', 'Sistem Informasi', 'Tambah Program Studi'],
            '/admin/fasilitas' => ['Fasilitas', 'Ruang Diskusi Daring', 'Tambah Fasilitas'],
            '/admin/hero-slide' => ['Hero Slide', 'Belajar Tanpa Batas, Raih Masa Depan', 'Tambah Hero Slide'],
            '/admin/testimoni' => ['Testimoni', 'Rina Kartika', 'Tambah Testimoni'],
            '/admin/site-link' => ['Tautan Situs', 'Portal Akademik', 'Layanan Akademik', 'Tambah Tautan'],
            '/admin/kategori-faq' => ['Kategori FAQ', 'Akademik', '4 FAQ', 'Tambah Kategori'],
            '/admin/faq' => ['FAQ', 'Bagaimana cara mengisi KRS?', 'Tambah FAQ'],
        ];

        foreach ($daftar as $url => $teks) {
            $response = $this->actingAs($this->admin)->get($url)->assertOk();

            foreach ($teks as $potongan) {
                $response->assertSee($potongan);
            }
        }
    }

    public function test_semua_form_tambah_dan_ubah_admin_dapat_ditampilkan_dengan_action_yang_benar(): void
    {
        $programId = StudyProgram::query()->where('slug', 'manajemen')->value('id');
        $facilityId = Facility::query()->where('slug', 'laboratorium-komputer-virtual')->value('id');
        $slideId = HeroSlide::query()->where('title', 'Kampus yang Terhubung dengan Anda')->value('id');
        $testimonialId = Testimonial::query()->where('name', 'Dimas Prasetyo')->value('id');
        $linkId = SiteLink::query()->where('label', 'Perpustakaan Digital')->value('id');
        $categoryId = FaqCategory::query()->where('slug', 'administrasi')->value('id');
        $faqId = Faq::query()->where('question', 'Bagaimana cara mengajukan cuti akademik?')->value('id');
        $postId = Post::query()->where('slug', 'pendaftaran-semester-ganjil-2026-2027')->value('id');
        $pageId = Page::query()->where('slug', 'portal-akademik')->value('id');

        $create = [
            '/admin/berita/create' => ['Tambah Berita', '/admin/berita', true],
            '/admin/halaman/create' => ['Tambah Halaman', '/admin/halaman', false],
            '/admin/program-studi/create' => ['Tambah Program Studi', '/admin/program-studi', true],
            '/admin/fasilitas/create' => ['Tambah Fasilitas', '/admin/fasilitas', true],
            '/admin/hero-slide/create' => ['Tambah Hero Slide', '/admin/hero-slide', true],
            '/admin/testimoni/create' => ['Tambah Testimoni', '/admin/testimoni', true],
            '/admin/site-link/create' => ['Tambah Tautan Situs', '/admin/site-link', false],
            '/admin/kategori-faq/create' => ['Tambah Kategori FAQ', '/admin/kategori-faq', false],
            '/admin/faq/create' => ['Tambah FAQ', '/admin/faq', false],
        ];

        foreach ($create as $url => [$judul, $action, $multipart]) {
            $response = $this->actingAs($this->admin)
                ->get($url)
                ->assertOk()
                ->assertSee($judul)
                ->assertSee('name="_token"', false)
                ->assertSee('action="'.url($action).'"', false);

            if ($multipart) {
                $response->assertSee('enctype="multipart/form-data"', false);
            }
        }

        $edit = [
            '/admin/berita/'.$postId.'/edit' => ['Ubah Berita', '/admin/berita/'.$postId, 'Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka', true],
            '/admin/halaman/'.$pageId.'/edit' => ['Ubah Halaman', '/admin/halaman/'.$pageId, 'Portal Akademik', false],
            '/admin/program-studi/'.$programId.'/edit' => ['Ubah Program Studi', '/admin/program-studi/'.$programId, 'Manajemen', true],
            '/admin/fasilitas/'.$facilityId.'/edit' => ['Ubah Fasilitas', '/admin/fasilitas/'.$facilityId, 'Laboratorium Komputer Virtual', true],
            '/admin/hero-slide/'.$slideId.'/edit' => ['Ubah Hero Slide', '/admin/hero-slide/'.$slideId, 'Kampus yang Terhubung dengan Anda', true],
            '/admin/testimoni/'.$testimonialId.'/edit' => ['Ubah Testimoni', '/admin/testimoni/'.$testimonialId, 'Dimas Prasetyo', true],
            '/admin/site-link/'.$linkId.'/edit' => ['Ubah Tautan Situs', '/admin/site-link/'.$linkId, 'Perpustakaan Digital', false],
            '/admin/kategori-faq/'.$categoryId.'/edit' => ['Ubah Kategori FAQ', '/admin/kategori-faq/'.$categoryId, 'Administrasi', false],
            '/admin/faq/'.$faqId.'/edit' => ['Ubah FAQ', '/admin/faq/'.$faqId, 'Bagaimana cara mengajukan cuti akademik?', false],
        ];

        foreach ($edit as $url => [$judul, $action, $teks, $multipart]) {
            $response = $this->actingAs($this->admin)
                ->get($url)
                ->assertOk()
                ->assertSee($judul)
                ->assertSee($teks)
                ->assertSee('action="'.url($action).'"', false)
                ->assertSee('name="_method" value="PUT"', false);

            if ($multipart) {
                $response->assertSee('enctype="multipart/form-data"', false);
            }
        }
    }

    public function test_data_admin_tidak_terdaftar_menghasilkan_404(): void
    {
        $this->actingAs($this->admin)->get('/admin/berita/999/edit')->assertNotFound();
        $this->actingAs($this->admin)->get('/admin/kategori-faq/999/edit')->assertNotFound();
        $this->actingAs($this->admin)->get('/admin/faq/999/edit')->assertNotFound();
        $this->actingAs($this->admin)->delete('/admin/berita/999')->assertNotFound();
    }

    public function test_crud_berita_mencakup_validasi_status_dan_halaman_publik(): void
    {
        $this->actingAs($this->admin)->post('/admin/berita', [
            'title' => 'Berita Baru',
            'slug' => 'berita-baru',
            'excerpt' => 'Ringkasan berita baru.',
            'body' => 'Isi berita baru.',
            'status' => 'draft',
        ])->assertRedirect('/admin/berita')->assertSessionHas('success');

        $post = Post::query()->where('slug', 'berita-baru')->firstOrFail();
        $this->assertSame($this->admin->id, $post->user_id);
        $this->assertSame('draft', $post->status);
        $this->assertNull($post->published_at);
        $this->get('/berita/berita-baru')->assertNotFound();

        $jumlah = Post::query()->count();
        $this->actingAs($this->admin)->post('/admin/berita', [
            'title' => 'Judul Lain',
            'slug' => 'berita-baru',
            'body' => 'Isi lain.',
            'status' => 'draft',
        ])->assertSessionHasErrors(['slug' => 'Slug sudah digunakan. Gunakan slug lain.']);
        $this->assertSame($jumlah, Post::query()->count());

        $this->actingAs($this->admin)->post('/admin/berita', [
            'title' => '',
            'slug' => '',
            'body' => '',
            'status' => 'arsip',
        ])->assertSessionHasErrors(['title', 'slug', 'body', 'status']);
        $this->assertSame('Kolom judul wajib diisi.', session('errors')->first('title'));
        $this->assertSame($jumlah, Post::query()->count());

        $this->actingAs($this->admin)->put('/admin/berita/'.$post->id, [
            'title' => 'Berita Baru Diperbarui',
            'slug' => 'berita-baru',
            'excerpt' => 'Ringkasan diperbarui.',
            'body' => 'Isi berita diperbarui.',
            'status' => 'published',
            'published_at' => '',
        ])->assertRedirect('/admin/berita');

        $post->refresh();
        $this->assertSame('published', $post->status);
        $this->assertNotNull($post->published_at);
        $this->get('/berita/berita-baru')
            ->assertOk()
            ->assertSee('Berita Baru Diperbarui')
            ->assertSee('Isi berita diperbarui.');

        $this->actingAs($this->admin)->put('/admin/berita/'.$post->id, [
            'title' => 'Berita Baru Diperbarui',
            'slug' => 'pendaftaran-semester-ganjil-2026-2027',
            'body' => 'Isi berita diperbarui.',
            'status' => 'published',
        ])->assertSessionHasErrors('slug');

        $this->actingAs($this->admin)->put('/admin/berita/'.$post->id, [
            'title' => 'Berita Baru Diperbarui',
            'slug' => 'berita-baru',
            'body' => 'Isi berita diperbarui.',
            'status' => 'draft',
        ])->assertRedirect('/admin/berita');

        $post->refresh();
        $this->assertSame('draft', $post->status);
        $this->get('/berita/berita-baru')->assertNotFound();

        $this->actingAs($this->admin)->delete('/admin/berita/'.$post->id)
            ->assertRedirect('/admin/berita')
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->get('/berita/berita-baru')->assertNotFound();
    }

    public function test_crud_halaman_mencakup_validasi_meta_dan_status_publik(): void
    {
        $this->actingAs($this->admin)->post('/admin/halaman', [
            'title' => 'Halaman Baru',
            'slug' => 'halaman-baru',
            'body' => "Paragraf pertama.\n\nParagraf kedua.",
            'meta_title' => 'Judul Meta Awal',
            'meta_description' => 'Deskripsi meta awal.',
            'status' => 'draft',
        ])->assertRedirect('/admin/halaman')->assertSessionHas('success');

        $page = Page::query()->where('slug', 'halaman-baru')->firstOrFail();
        $this->get('/halaman/halaman-baru')->assertNotFound();

        $this->actingAs($this->admin)->post('/admin/halaman', [
            'title' => 'Halaman Lain',
            'slug' => 'halaman-baru',
            'body' => 'Isi.',
            'meta_title' => str_repeat('a', 256),
            'meta_description' => str_repeat('b', 501),
            'status' => 'draft',
        ])->assertSessionHasErrors(['slug', 'meta_title', 'meta_description']);
        $this->assertStringContainsString('maksimal 255 karakter', session('errors')->first('meta_title'));
        $this->assertStringContainsString('maksimal 500 karakter', session('errors')->first('meta_description'));

        $this->actingAs($this->admin)->post('/admin/halaman', [
            'title' => '',
            'slug' => '',
            'body' => '',
            'status' => 'salah',
        ])->assertSessionHasErrors(['title', 'slug', 'body', 'status']);

        $this->actingAs($this->admin)->put('/admin/halaman/'.$page->id, [
            'title' => 'Halaman Baru Diperbarui',
            'slug' => 'halaman-baru',
            'body' => 'Isi halaman yang sudah terbit.',
            'meta_title' => 'Judul Meta Halaman Baru',
            'meta_description' => 'Deskripsi meta halaman baru.',
            'status' => 'published',
        ])->assertRedirect('/admin/halaman');

        $this->get('/halaman/halaman-baru')
            ->assertOk()
            ->assertSee('<title>Judul Meta Halaman Baru</title>', false)
            ->assertSee('<meta name="description" content="Deskripsi meta halaman baru." />', false)
            ->assertSee('Halaman Baru Diperbarui')
            ->assertSee('Isi halaman yang sudah terbit.');

        $this->actingAs($this->admin)->put('/admin/halaman/'.$page->id, [
            'title' => 'Halaman Baru Diperbarui',
            'slug' => 'halaman-baru',
            'body' => 'Isi halaman yang sudah terbit.',
            'status' => 'draft',
        ])->assertRedirect('/admin/halaman');
        $this->get('/halaman/halaman-baru')->assertNotFound();

        $this->actingAs($this->admin)->delete('/admin/halaman/'.$page->id)
            ->assertRedirect('/admin/halaman');
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    public function test_crud_program_studi_mencakup_validasi_urutan_dan_urutan_publik(): void
    {
        $this->actingAs($this->admin)->post('/admin/program-studi', [
            'name' => 'Program Studi Uji A',
            'slug' => 'program-studi-uji-a',
            'description' => 'Deskripsi program studi uji A.',
            'status' => 'published',
            'sort_order' => 0,
        ])->assertRedirect('/admin/program-studi')->assertSessionHas('success');

        $this->actingAs($this->admin)->post('/admin/program-studi', [
            'name' => 'Program Studi Uji B',
            'slug' => 'program-studi-uji-b',
            'description' => 'Deskripsi program studi uji B.',
            'status' => 'published',
            'sort_order' => 0,
        ])->assertRedirect('/admin/program-studi');

        $a = StudyProgram::query()->where('slug', 'program-studi-uji-a')->firstOrFail();
        $b = StudyProgram::query()->where('slug', 'program-studi-uji-b')->firstOrFail();

        $this->get('/program-studi')
            ->assertOk()
            ->assertSeeInOrder(['Program Studi Uji A', 'Program Studi Uji B', 'Sistem Informasi']);

        $this->actingAs($this->admin)->put('/admin/program-studi/'.$a->id, [
            'name' => 'Program Studi Uji A',
            'slug' => 'program-studi-uji-a',
            'description' => 'Deskripsi program studi uji A.',
            'status' => 'published',
            'sort_order' => 1,
        ])->assertRedirect('/admin/program-studi');

        $this->get('/program-studi')
            ->assertOk()
            ->assertSeeInOrder(['Program Studi Uji B', 'Sistem Informasi', 'Program Studi Uji A']);

        $this->actingAs($this->admin)->post('/admin/program-studi', [
            'name' => 'Program Studi Uji C',
            'slug' => 'program-studi-uji-a',
            'description' => 'Deskripsi.',
            'status' => 'published',
            'sort_order' => 10000,
        ])->assertSessionHasErrors(['slug', 'sort_order']);

        $this->actingAs($this->admin)->post('/admin/program-studi', [
            'name' => '',
            'slug' => '',
            'description' => '',
            'status' => 'salah',
            'sort_order' => -1,
        ])->assertSessionHasErrors(['name', 'slug', 'description', 'status', 'sort_order']);
        $this->assertSame('Kolom nama wajib diisi.', session('errors')->first('name'));

        $this->actingAs($this->admin)->delete('/admin/program-studi/'.$a->id)
            ->assertRedirect('/admin/program-studi');
        $this->assertDatabaseMissing('study_programs', ['id' => $a->id]);
        $this->get('/program-studi/program-studi-uji-a')->assertNotFound();
        $this->get('/program-studi/program-studi-uji-b')->assertOk();
    }

    public function test_crud_fasilitas_mencakup_validasi_dan_status_aktif(): void
    {
        $this->actingAs($this->admin)->post('/admin/fasilitas', [
            'name' => 'Fasilitas Uji',
            'slug' => 'fasilitas-uji',
            'description' => 'Deskripsi fasilitas uji.',
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect('/admin/fasilitas')->assertSessionHas('success');

        $facility = Facility::query()->where('slug', 'fasilitas-uji')->firstOrFail();
        $this->assertTrue($facility->is_active);
        $this->get('/fasilitas/fasilitas-uji')->assertOk()->assertSee('Fasilitas Uji');
        $this->get('/fasilitas')
            ->assertOk()
            ->assertSeeInOrder(['Fasilitas Uji', 'Perpustakaan Digital']);

        $this->actingAs($this->admin)->put('/admin/fasilitas/'.$facility->id, [
            'name' => 'Fasilitas Uji',
            'slug' => 'fasilitas-uji',
            'description' => 'Deskripsi fasilitas uji.',
            'sort_order' => 0,
            'is_active' => '0',
        ])->assertRedirect('/admin/fasilitas');

        $facility->refresh();
        $this->assertFalse($facility->is_active);
        $this->get('/fasilitas/fasilitas-uji')->assertNotFound();
        $this->get('/fasilitas')->assertOk()->assertDontSee('Fasilitas Uji');

        $this->actingAs($this->admin)->post('/admin/fasilitas', [
            'name' => 'Fasilitas Salah',
            'slug' => 'perpustakaan-digital',
            'description' => 'Deskripsi.',
            'sort_order' => 10000,
            'is_active' => 'mungkin',
        ])->assertSessionHasErrors(['slug', 'sort_order', 'is_active']);

        $this->actingAs($this->admin)->post('/admin/fasilitas', [
            'name' => '',
            'slug' => '',
            'description' => '',
            'sort_order' => -1,
        ])->assertSessionHasErrors(['name', 'slug', 'description', 'sort_order']);

        $this->actingAs($this->admin)->delete('/admin/fasilitas/'.$facility->id)
            ->assertRedirect('/admin/fasilitas');
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_crud_hero_slide_mencakup_validasi_gambar_cta_dan_status_aktif(): void
    {
        $disk = $this->prepareMediaDisk();

        $this->actingAs($this->admin)->post('/admin/hero-slide', [
            'title' => 'Slide Tanpa Gambar',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('hero_slides', ['title' => 'Slide Tanpa Gambar']);

        $this->actingAs($this->admin)->post('/admin/hero-slide', [
            'title' => 'Slide Uji',
            'image' => $this->fakeImage('slide.png'),
            'cta_label' => 'Lihat Program',
            'cta_url' => 'javascript:alert(1)',
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertSessionHasErrors('cta_url');
        $this->assertDatabaseMissing('hero_slides', ['title' => 'Slide Uji']);
        $this->assertSame([], $disk->allFiles());

        $this->actingAs($this->admin)->post('/admin/hero-slide', [
            'title' => 'Slide Uji',
            'image' => $this->fakeImage('slide.png'),
            'cta_label' => 'Lihat Program',
            'cta_url' => '',
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertSessionHasErrors('cta_url');
        $this->assertSame([], $disk->allFiles());

        $this->actingAs($this->admin)->post('/admin/hero-slide', [
            'title' => 'Slide Uji',
            'subtitle' => 'Subjudul slide uji.',
            'image' => $this->fakeImage('slide.png'),
            'cta_label' => 'Lihat Program',
            'cta_url' => '/program-studi',
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect('/admin/hero-slide')->assertSessionHas('success');

        $slide = HeroSlide::query()->where('title', 'Slide Uji')->firstOrFail();
        $this->assertNotNull($slide->image);
        $this->assertTrue($slide->is_active);
        $disk->assertExists($slide->image);
        $this->get('/')->assertOk()->assertSee('Slide Uji')->assertSee('/program-studi');

        $this->actingAs($this->admin)->put('/admin/hero-slide/'.$slide->id, [
            'title' => 'Slide Uji Diperbarui',
            'subtitle' => 'Subjudul diperbarui.',
            'cta_label' => 'Lihat Program',
            'cta_url' => '/program-studi',
            'sort_order' => 0,
            'is_active' => '0',
        ])->assertRedirect('/admin/hero-slide');

        $slide->refresh();
        $this->assertSame('Slide Uji Diperbarui', $slide->title);
        $this->assertFalse($slide->is_active);
        $this->assertNotNull($slide->image);
        $this->get('/')->assertOk()->assertDontSee('Slide Uji Diperbarui');

        $oldImage = $slide->image;
        $this->actingAs($this->admin)->delete('/admin/hero-slide/'.$slide->id)
            ->assertRedirect('/admin/hero-slide');
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        $disk->assertMissing($oldImage);
    }

    public function test_crud_testimoni_mencakup_validasi_dan_status_aktif(): void
    {
        $this->actingAs($this->admin)->post('/admin/testimoni', [
            'name' => 'Testimoni Uji',
            'role_affiliation' => 'Mahasiswa Uji',
            'quote' => 'Kutipan testimoni uji.',
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect('/admin/testimoni')->assertSessionHas('success');

        $testimonial = Testimonial::query()->where('name', 'Testimoni Uji')->firstOrFail();
        $this->assertTrue($testimonial->is_active);
        $this->get('/')->assertOk()->assertSee('Testimoni Uji')->assertSee('Kutipan testimoni uji.');

        $this->actingAs($this->admin)->put('/admin/testimoni/'.$testimonial->id, [
            'name' => 'Testimoni Uji',
            'role_affiliation' => 'Mahasiswa Uji',
            'quote' => 'Kutipan testimoni uji.',
            'sort_order' => 0,
            'is_active' => '0',
        ])->assertRedirect('/admin/testimoni');

        $testimonial->refresh();
        $this->assertFalse($testimonial->is_active);
        $this->get('/')->assertOk()->assertDontSee('Testimoni Uji');

        $this->actingAs($this->admin)->post('/admin/testimoni', [
            'name' => '',
            'role_affiliation' => str_repeat('r', 256),
            'quote' => '',
            'sort_order' => 10000,
        ])->assertSessionHasErrors(['name', 'role_affiliation', 'quote', 'sort_order']);

        $this->actingAs($this->admin)->delete('/admin/testimoni/'.$testimonial->id)
            ->assertRedirect('/admin/testimoni');
        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
    }

    public function test_crud_site_link_dan_validasi_url_aman(): void
    {
        $this->actingAs($this->admin)->post('/admin/site-link', [
            'label' => 'Tautan Uji Internal',
            'url' => '/program-studi',
            'group_name' => 'Grup Uji',
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect('/admin/site-link')->assertSessionHas('success');

        $link = SiteLink::query()->where('label', 'Tautan Uji Internal')->firstOrFail();
        $this->assertTrue($link->is_active);
        $this->get('/')->assertOk()->assertSee('Tautan Uji Internal')->assertSee('/program-studi');

        $this->actingAs($this->admin)->put('/admin/site-link/'.$link->id, [
            'label' => 'Tautan Uji Eksternal',
            'url' => 'https://contoh.test/halaman',
            'group_name' => '',
            'sort_order' => 0,
            'is_active' => '0',
        ])->assertRedirect('/admin/site-link');

        $link->refresh();
        $this->assertSame('https://contoh.test/halaman', $link->url);
        $this->assertFalse($link->is_active);
        $this->get('/')->assertOk()->assertDontSee('Tautan Uji Eksternal');

        foreach (['javascript:alert(1)', 'data:text/html,<script>alert(1)</script>', '//evil.test/path', '/\\evil.test', 'ftp://contoh.test/file', 'bukan-url'] as $urlBerbahaya) {
            $this->actingAs($this->admin)->post('/admin/site-link', [
                'label' => 'Tautan Berbahaya',
                'url' => $urlBerbahaya,
                'sort_order' => 0,
            ])->assertSessionHasErrors('url');
        }

        $this->actingAs($this->admin)->post('/admin/site-link', [
            'label' => '',
            'url' => '',
            'group_name' => str_repeat('g', 101),
            'sort_order' => -1,
        ])->assertSessionHasErrors(['label', 'url', 'group_name', 'sort_order']);
        $this->assertDatabaseMissing('site_links', ['label' => 'Tautan Berbahaya']);

        $this->actingAs($this->admin)->delete('/admin/site-link/'.$link->id)
            ->assertRedirect('/admin/site-link');
        $this->assertDatabaseMissing('site_links', ['id' => $link->id]);
    }
}
