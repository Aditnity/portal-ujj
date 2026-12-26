<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Mockery;
use RuntimeException;
use Tests\Support\InteractsWithMedia;
use Tests\TestCase;

class AdminMediaTest extends TestCase
{
    use InteractsWithMedia;
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create([
            'email' => 'admin-'.Str::lower(Str::random(10)).'@contoh.test',
            'password' => Str::password(24),
        ]);
    }

    public function test_unggahan_valid_tersimpan_di_s3_dengan_nama_acak_untuk_semua_modul(): void
    {
        $disk = $this->prepareMediaDisk();

        $this->actingAs($this->admin)->post('/admin/berita', [
            'title' => 'Berita Bergambar',
            'slug' => 'berita-bergambar',
            'excerpt' => 'Ringkasan berita bergambar.',
            'body' => 'Isi berita bergambar.',
            'cover_image' => $this->fakeImage('foto-sampul-asli.png', 'png'),
            'status' => 'published',
        ])->assertRedirect('/admin/berita')->assertSessionHas('success');

        $post = Post::query()->where('slug', 'berita-bergambar')->firstOrFail();
        $pathBerita = $post->cover_image;
        $this->assertMediaPath($pathBerita, 'berita', 'png', 'foto-sampul-asli');
        $disk->assertExists($pathBerita);
        $this->assertSame('https://media.uji.test/'.$pathBerita, $post->cover_image_url);
        $this->assertStringNotContainsString('base64', $pathBerita);
        $this->get('/berita/berita-bergambar')
            ->assertOk()
            ->assertSee('https://media.uji.test/'.$pathBerita, false);

        $this->actingAs($this->admin)->post('/admin/program-studi', [
            'name' => 'Program Bergambar',
            'slug' => 'program-bergambar',
            'description' => 'Deskripsi program bergambar.',
            'image' => $this->fakeImage('program-asli.jpg', 'jpg'),
            'status' => 'published',
            'sort_order' => 0,
        ])->assertRedirect('/admin/program-studi');

        $program = StudyProgram::query()->where('slug', 'program-bergambar')->firstOrFail();
        $pathProgram = $program->image;
        $this->assertMediaPath($pathProgram, 'program-studi', 'jpg', 'program-asli');
        $disk->assertExists($pathProgram);
        $this->get('/program-studi/program-bergambar')
            ->assertOk()
            ->assertSee('https://media.uji.test/'.$pathProgram, false);

        $this->actingAs($this->admin)->post('/admin/fasilitas', [
            'name' => 'Fasilitas Bergambar',
            'slug' => 'fasilitas-bergambar',
            'description' => 'Deskripsi fasilitas bergambar.',
            'image' => $this->fakeImage('fasilitas-asli.webp', 'webp'),
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect('/admin/fasilitas');

        $facility = Facility::query()->where('slug', 'fasilitas-bergambar')->firstOrFail();
        $pathFasilitas = $facility->image;
        $this->assertMediaPath($pathFasilitas, 'fasilitas', 'webp', 'fasilitas-asli');
        $disk->assertExists($pathFasilitas);
        $this->get('/fasilitas/fasilitas-bergambar')
            ->assertOk()
            ->assertSee('https://media.uji.test/'.$pathFasilitas, false);

        $this->actingAs($this->admin)->post('/admin/hero-slide', [
            'title' => 'Slide Bergambar',
            'subtitle' => 'Subjudul slide.',
            'image' => $this->fakeImage('slide-asli.png', 'png'),
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect('/admin/hero-slide');

        $slide = HeroSlide::query()->where('title', 'Slide Bergambar')->firstOrFail();
        $pathSlide = $slide->image;
        $this->assertMediaPath($pathSlide, 'hero-slide', 'png', 'slide-asli');
        $disk->assertExists($pathSlide);
        $this->get('/')->assertOk()->assertSee('https://media.uji.test/'.$pathSlide, false);

        $this->actingAs($this->admin)->post('/admin/testimoni', [
            'name' => 'Testimoni Bergambar',
            'role_affiliation' => 'Mahasiswa',
            'quote' => 'Kutipan testimoni bergambar.',
            'photo' => $this->fakeImage('avatar-asli.jpg', 'jpg'),
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect('/admin/testimoni');

        $testimonial = Testimonial::query()->where('name', 'Testimoni Bergambar')->firstOrFail();
        $pathFoto = $testimonial->photo;
        $this->assertMediaPath($pathFoto, 'testimoni', 'jpg', 'avatar-asli');
        $disk->assertExists($pathFoto);
        $this->get('/')->assertOk()->assertSee('https://media.uji.test/'.$pathFoto, false);

        $this->assertCount(5, $disk->allFiles());
    }

    public function test_unggahan_ditolak_untuk_svg_mime_salah_dan_ukuran_lebih_dari_2mb(): void
    {
        $disk = $this->prepareMediaDisk();

        $modul = [
            [
                'url' => '/admin/berita',
                'field' => 'cover_image',
                'tabel' => 'posts',
                'kolom' => 'slug',
                'nilai' => 'berita-ditolak',
                'data' => [
                    'title' => 'Berita Ditolak',
                    'slug' => 'berita-ditolak',
                    'body' => 'Isi.',
                    'status' => 'draft',
                ],
            ],
            [
                'url' => '/admin/program-studi',
                'field' => 'image',
                'tabel' => 'study_programs',
                'kolom' => 'slug',
                'nilai' => 'program-ditolak',
                'data' => [
                    'name' => 'Program Ditolak',
                    'slug' => 'program-ditolak',
                    'description' => 'Deskripsi.',
                    'status' => 'draft',
                    'sort_order' => 0,
                ],
            ],
            [
                'url' => '/admin/fasilitas',
                'field' => 'image',
                'tabel' => 'facilities',
                'kolom' => 'slug',
                'nilai' => 'fasilitas-ditolak',
                'data' => [
                    'name' => 'Fasilitas Ditolak',
                    'slug' => 'fasilitas-ditolak',
                    'description' => 'Deskripsi.',
                    'sort_order' => 0,
                    'is_active' => '1',
                ],
            ],
            [
                'url' => '/admin/hero-slide',
                'field' => 'image',
                'tabel' => 'hero_slides',
                'kolom' => 'title',
                'nilai' => 'Slide Ditolak',
                'data' => [
                    'title' => 'Slide Ditolak',
                    'sort_order' => 0,
                    'is_active' => '1',
                ],
            ],
            [
                'url' => '/admin/testimoni',
                'field' => 'photo',
                'tabel' => 'testimonials',
                'kolom' => 'name',
                'nilai' => 'Testimoni Ditolak',
                'data' => [
                    'name' => 'Testimoni Ditolak',
                    'quote' => 'Kutipan.',
                    'sort_order' => 0,
                    'is_active' => '1',
                ],
            ],
        ];

        $fileTidakValid = [
            'svg' => $this->fakeSvg('vektor.svg'),
            'teks_berekstensi_png' => $this->realFileWithContent('palsu.png', 'ini bukan gambar sama sekali'),
            'lewat_2mb' => $this->fakeLargePng('terlalu-besar.png'),
        ];

        foreach ($modul as $item) {
            foreach ($fileTidakValid as $jenis => $file) {
                $response = $this->actingAs($this->admin)->post($item['url'], array_merge(
                    $item['data'],
                    [$item['field'] => $file]
                ));

                $response->assertSessionHasErrors($item['field']);
                $this->assertDatabaseMissing($item['tabel'], [$item['kolom'] => $item['nilai']]);
                $this->assertSame([], $disk->allFiles(), "File tidak valid ({$jenis}) tidak boleh tersimpan.");
            }
        }
    }

    public function test_mengganti_gambar_menghapus_objek_lama_dan_menyimpan_path_baru(): void
    {
        $disk = $this->prepareMediaDisk();

        $this->actingAs($this->admin)->post('/admin/hero-slide', [
            'title' => 'Slide Ganti Gambar',
            'image' => $this->fakeImage('slide-awal.png', 'png'),
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect('/admin/hero-slide');

        $slide = HeroSlide::query()->where('title', 'Slide Ganti Gambar')->firstOrFail();
        $gambarLama = $slide->image;
        $disk->assertExists($gambarLama);

        $this->actingAs($this->admin)->put('/admin/hero-slide/'.$slide->id, [
            'title' => 'Slide Ganti Gambar',
            'image' => $this->fakeImage('slide-baru.webp', 'webp'),
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect('/admin/hero-slide')->assertSessionHas('success');

        $slide->refresh();
        $gambarBaru = $slide->image;
        $this->assertNotSame($gambarLama, $gambarBaru);
        $this->assertMediaPath($gambarBaru, 'hero-slide', 'webp', 'slide-baru');
        $disk->assertMissing($gambarLama);
        $disk->assertExists($gambarBaru);
        $this->assertCount(1, $disk->allFiles());
    }

    public function test_menghapus_gambar_lewat_checkbox_menghapus_objek_dan_mengosongkan_kolom(): void
    {
        $disk = $this->prepareMediaDisk();

        $this->actingAs($this->admin)->post('/admin/fasilitas', [
            'name' => 'Fasilitas Hapus Gambar',
            'slug' => 'fasilitas-hapus-gambar',
            'description' => 'Deskripsi.',
            'image' => $this->fakeImage('fasilitas.png', 'png'),
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect('/admin/fasilitas');

        $facility = Facility::query()->where('slug', 'fasilitas-hapus-gambar')->firstOrFail();
        $path = $facility->image;
        $disk->assertExists($path);

        $this->actingAs($this->admin)->put('/admin/fasilitas/'.$facility->id, [
            'name' => 'Fasilitas Hapus Gambar',
            'slug' => 'fasilitas-hapus-gambar',
            'description' => 'Deskripsi.',
            'remove_image' => '1',
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect('/admin/fasilitas');

        $facility->refresh();
        $this->assertNull($facility->image);
        $disk->assertMissing($path);
        $this->get('/fasilitas/fasilitas-hapus-gambar')->assertOk()->assertSee('Fasilitas Hapus Gambar');
    }

    public function test_menghapus_konten_menghapus_objek_gambarnya(): void
    {
        $disk = $this->prepareMediaDisk();

        $this->actingAs($this->admin)->post('/admin/berita', [
            'title' => 'Berita Akan Dihapus',
            'slug' => 'berita-akan-dihapus',
            'body' => 'Isi berita.',
            'cover_image' => $this->fakeImage('sampul.png', 'png'),
            'status' => 'published',
        ])->assertRedirect('/admin/berita');

        $post = Post::query()->where('slug', 'berita-akan-dihapus')->firstOrFail();
        $path = $post->cover_image;
        $disk->assertExists($path);

        $this->actingAs($this->admin)->delete('/admin/berita/'.$post->id)
            ->assertRedirect('/admin/berita');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $disk->assertMissing($path);
    }

    public function test_kegagalan_unggah_ke_s3_tidak_mengubah_data_atau_merusak_objek_lama(): void
    {
        $disk = $this->prepareMediaDisk();

        $this->actingAs($this->admin)->post('/admin/program-studi', [
            'name' => 'Program Stabil',
            'slug' => 'program-stabil',
            'description' => 'Deskripsi awal.',
            'image' => $this->fakeImage('awal.png', 'png'),
            'status' => 'published',
            'sort_order' => 0,
        ])->assertRedirect('/admin/program-studi');

        $program = StudyProgram::query()->where('slug', 'program-stabil')->firstOrFail();
        $pathLama = $program->image;
        $namaAwal = $program->name;

        Storage::set('s3', $this->failingDisk());

        $this->actingAs($this->admin)->put('/admin/program-studi/'.$program->id, [
            'name' => 'Program Berubah',
            'slug' => 'program-stabil',
            'description' => 'Deskripsi berubah.',
            'image' => $this->fakeImage('pengganti.png', 'png'),
            'status' => 'published',
            'sort_order' => 0,
        ])->assertSessionHasErrors('image');

        $program->refresh();
        $this->assertSame($namaAwal, $program->name);
        $this->assertSame($pathLama, $program->image);

        Storage::set('s3', $disk);
        $disk->assertExists($pathLama);
        $this->assertCount(1, $disk->allFiles());

        $jumlah = StudyProgram::query()->count();
        Storage::set('s3', $this->failingDisk());

        $this->actingAs($this->admin)->post('/admin/program-studi', [
            'name' => 'Program Baru Gagal',
            'slug' => 'program-baru-gagal',
            'description' => 'Deskripsi.',
            'image' => $this->fakeImage('baru.png', 'png'),
            'status' => 'draft',
            'sort_order' => 0,
        ])->assertSessionHasErrors('image');

        $this->assertSame($jumlah, StudyProgram::query()->count());
        $this->assertDatabaseMissing('study_programs', ['slug' => 'program-baru-gagal']);

        Storage::set('s3', $disk);
        $this->assertCount(1, $disk->allFiles());
    }

    private function assertMediaPath(?string $path, string $direktori, string $ekstensi, string $namaAsli): void
    {
        $this->assertNotNull($path);
        $this->assertMatchesRegularExpression(
            '#^'.preg_quote($direktori, '#').'/[A-Za-z0-9]{40}\.'.preg_quote($ekstensi, '#').'$#',
            $path
        );
        $this->assertStringNotContainsString($namaAsli, $path);
        $this->assertStringNotContainsString('foto-sampul-asli', $path);
    }

    private function failingDisk(): Filesystem
    {
        $mock = Mockery::mock(Filesystem::class);
        $mock->shouldReceive('putFileAs')->andThrow(new RuntimeException('S3 tidak dapat diakses.'));

        return $mock;
    }
}
