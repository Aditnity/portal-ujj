<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private string $adminEmail;

    private string $adminPassword;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminEmail = 'admin-'.Str::lower(Str::random(10)).'@contoh.test';
        $this->adminPassword = Str::password(24);
        $this->admin = User::factory()->admin()->create([
            'email' => $this->adminEmail,
            'password' => $this->adminPassword,
        ]);
    }

    public function test_halaman_login_admin_dapat_ditampilkan(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Masuk Panel Admin')
            ->assertSee('Universitas Jarak Jauh')
            ->assertSee('action="'.route('admin.login.store').'"', false)
            ->assertSee('name="_token"', false)
            ->assertDontSee('Lupa password')
            ->assertDontSee('Ingat saya');
    }

    public function test_tamu_diarahkan_ke_halaman_login_untuk_semua_rute_admin(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        foreach (['berita', 'halaman', 'program-studi', 'fasilitas', 'hero-slide', 'testimoni', 'site-link', 'kategori-faq', 'faq'] as $resource) {
            $this->get('/admin/'.$resource)->assertRedirect('/admin/login');
            $this->get('/admin/'.$resource.'/create')->assertRedirect('/admin/login');
        }

        $this->post('/admin/berita', [
            'title' => 'Tidak Boleh Tersimpan',
            'slug' => 'tidak-boleh-tersimpan',
            'body' => 'Isi.',
            'status' => 'draft',
        ])->assertRedirect('/admin/login');

        $this->delete('/admin/faq/1')->assertRedirect('/admin/login');
        $this->post('/admin/logout')->assertRedirect('/admin/login');

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_pengguna_non_admin_mendapat_403_pada_rute_admin(): void
    {
        $nonAdmin = User::factory()->create();

        $this->actingAs($nonAdmin)->get('/admin')->assertForbidden();
        $this->actingAs($nonAdmin)->get('/admin/berita')->assertForbidden();
        $this->actingAs($nonAdmin)->get('/admin/berita/create')->assertForbidden();
        $this->actingAs($nonAdmin)->post('/admin/berita', [
            'title' => 'Tidak Boleh Tersimpan',
            'slug' => 'tidak-boleh-tersimpan',
            'body' => 'Isi.',
            'status' => 'draft',
        ])->assertForbidden();
        $this->actingAs($nonAdmin)->post('/admin/logout')->assertForbidden();

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_admin_dapat_login_dan_sesi_diperbarui(): void
    {
        $this->get('/admin/login')->assertOk();
        $sessionSebelum = session()->getId();

        $response = $this->post('/admin/login', [
            'email' => Str::upper($this->adminEmail),
            'password' => $this->adminPassword,
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin);
        $this->assertNotSame($sessionSebelum, session()->getId());

        $this->get('/admin')->assertOk()->assertSee('Dasbor');
    }

    public function test_login_gagal_memberi_pesan_generik_tanpa_membuat_sesi(): void
    {
        $nonAdminPassword = Str::password(24);
        $nonAdmin = User::factory()->create([
            'email' => 'pengguna-'.Str::lower(Str::random(8)).'@contoh.test',
            'password' => $nonAdminPassword,
        ]);

        $kasus = [
            ['email' => $this->adminEmail, 'password' => Str::password(24).'salah'],
            ['email' => 'tidak-terdaftar-'.Str::lower(Str::random(8)).'@contoh.test', 'password' => Str::password(24)],
            ['email' => $nonAdmin->email, 'password' => $nonAdminPassword],
        ];

        foreach ($kasus as $kredensial) {
            $response = $this->post('/admin/login', $kredensial);

            $response->assertStatus(302);
            $this->assertGuest();
            $this->assertNull(session()->getOldInput('password'));

            $this->get('/admin/login')
                ->assertOk()
                ->assertSee('Email atau password salah.')
                ->assertDontSee($kredensial['password']);
        }
    }

    public function test_password_tersimpan_dalam_bentuk_hash(): void
    {
        $this->assertNotSame($this->adminPassword, $this->admin->getRawOriginal('password'));
        $this->assertTrue(Hash::check($this->adminPassword, $this->admin->getRawOriginal('password')));
    }

    public function test_rate_limit_lima_percobaan_gagal_per_menit(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'email' => $this->adminEmail,
                'password' => Str::password(24).'salah',
            ])->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        }

        $this->assertGuest();

        $response = $this->post('/admin/login', [
            'email' => $this->adminEmail,
            'password' => $this->adminPassword,
        ]);

        $response->assertSessionHasErrors('email');
        $pesan = session('errors')->first('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login', $pesan);
        $this->assertStringContainsString('detik', $pesan);
        $this->assertGuest();
    }

    public function test_admin_dapat_logout_dan_sesi_diinvalidasi(): void
    {
        $this->actingAs($this->admin)->get('/admin')->assertOk();
        $sessionSebelum = session()->getId();

        $response = $this->post('/admin/logout');

        $response->assertRedirect('/admin/login');
        $response->assertSessionHas('status', 'Anda telah keluar dari panel admin.');
        $this->assertGuest();
        $this->assertNotSame($sessionSebelum, session()->getId());
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_logout_hanya_menerima_post(): void
    {
        $this->actingAs($this->admin)->get('/admin/logout')->assertStatus(405);
    }

    public function test_admin_yang_sudah_login_diarahkan_dari_halaman_login(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/login')
            ->assertRedirect('/admin');
    }

    public function test_login_tidak_menyimpan_post_atau_mengubah_data(): void
    {
        $this->post('/admin/login', [
            'email' => $this->adminEmail,
            'password' => $this->adminPassword,
        ])->assertRedirect('/admin');

        $this->assertSame(0, Post::query()->count());
    }
}
