<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\User;
use Database\Seeders\KontenSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminFaqTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create([
            'email' => 'admin-'.Str::lower(Str::random(10)).'@contoh.test',
            'password' => Str::password(24),
        ]);

        $this->seed(KontenSeeder::class);
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_kategori_kosong(): void
    {
        $this->actingAs($this->admin)->post('/admin/kategori-faq', [
            'name' => 'Kategori Baru',
            'slug' => 'kategori-baru',
            'description' => 'Deskripsi kategori baru.',
            'sort_order' => 0,
        ])->assertRedirect('/admin/kategori-faq')->assertSessionHas('success');

        $category = FaqCategory::query()->where('slug', 'kategori-baru')->firstOrFail();
        $this->assertSame(0, $category->sort_order);

        $this->actingAs($this->admin)->get('/admin/kategori-faq')
            ->assertOk()
            ->assertSee('Kategori Baru');

        $this->get('/bantuan')
            ->assertOk()
            ->assertDontSee('Kategori Baru');

        $this->actingAs($this->admin)->put('/admin/kategori-faq/'.$category->id, [
            'name' => 'Kategori Baru Diperbarui',
            'slug' => 'kategori-baru-diperbarui',
            'description' => 'Deskripsi diperbarui.',
            'sort_order' => 5,
        ])->assertRedirect('/admin/kategori-faq')->assertSessionHas('success');

        $category->refresh();
        $this->assertSame('Kategori Baru Diperbarui', $category->name);
        $this->assertSame('kategori-baru-diperbarui', $category->slug);
        $this->assertSame(5, $category->sort_order);

        $this->actingAs($this->admin)->delete('/admin/kategori-faq/'.$category->id)
            ->assertRedirect('/admin/kategori-faq')
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('faq_categories', ['id' => $category->id]);
    }

    public function test_kategori_faq_mengikuti_urutan_sort_order_lalu_id_di_admin(): void
    {
        FaqCategory::query()->create([
            'name' => 'Kategori Paling Awal',
            'slug' => 'kategori-paling-awal',
            'sort_order' => 0,
        ]);
        FaqCategory::query()->create([
            'name' => 'Kategori Paling Awal Kedua',
            'slug' => 'kategori-paling-awal-kedua',
            'sort_order' => 0,
        ]);

        $this->actingAs($this->admin)->get('/admin/kategori-faq')
            ->assertOk()
            ->assertSeeInOrder([
                'Kategori Paling Awal',
                'Kategori Paling Awal Kedua',
                'Keuangan',
            ]);
    }

    public function test_validasi_kategori_faq_ditolak_tanpa_mengubah_data(): void
    {
        $category = FaqCategory::query()->where('slug', 'akademik')->firstOrFail();
        $jumlah = FaqCategory::query()->count();

        $this->actingAs($this->admin)->post('/admin/kategori-faq', [
            'name' => '',
            'slug' => 'akademik',
            'description' => str_repeat('d', 501),
            'sort_order' => 10000,
        ])->assertSessionHasErrors(['name', 'slug', 'description', 'sort_order']);

        $this->assertSame($jumlah, FaqCategory::query()->count());
        $this->assertSame('Slug sudah digunakan. Gunakan slug lain.', session('errors')->first('slug'));
        $this->assertStringContainsString('maksimal 500 karakter', session('errors')->first('description'));

        $this->actingAs($this->admin)->post('/admin/kategori-faq', [
            'name' => 'Kategori Invalid',
            'slug' => 'kategori-invalid',
            'sort_order' => -1,
        ])->assertSessionHasErrors('sort_order');
        $this->assertDatabaseMissing('faq_categories', ['slug' => 'kategori-invalid']);

        $this->actingAs($this->admin)->put('/admin/kategori-faq/'.$category->id, [
            'name' => '',
            'slug' => '',
            'sort_order' => null,
        ])->assertSessionHasErrors(['name', 'slug']);

        $category->refresh();
        $this->assertSame('Akademik', $category->name);
        $this->assertSame('akademik', $category->slug);
    }

    public function test_admin_dapat_crud_faq_dan_perpindahan_kategori(): void
    {
        $akademik = FaqCategory::query()->where('slug', 'akademik')->firstOrFail();
        $layanan = FaqCategory::query()->where('slug', 'layanan-portal')->firstOrFail();

        $this->actingAs($this->admin)->post('/admin/faq', [
            'faq_category_id' => $akademik->id,
            'question' => 'Pertanyaan FAQ Baru?',
            'answer' => 'Jawaban FAQ baru.',
            'sort_order' => 0,
            'status' => 'draft',
        ])->assertRedirect('/admin/faq')->assertSessionHas('success');

        $faq = Faq::query()->where('question', 'Pertanyaan FAQ Baru?')->firstOrFail();
        $this->assertSame('draft', $faq->status);

        $this->actingAs($this->admin)->get('/admin/faq')
            ->assertOk()
            ->assertSee('Pertanyaan FAQ Baru?');

        $this->get('/bantuan')->assertOk()->assertDontSee('Pertanyaan FAQ Baru?');
        $this->get('/bantuan?q=FAQ+Baru')->assertOk()->assertSee('FAQ tidak ditemukan');

        $this->actingAs($this->admin)->put('/admin/faq/'.$faq->id, [
            'faq_category_id' => $akademik->id,
            'question' => 'Pertanyaan FAQ Baru?',
            'answer' => 'Jawaban FAQ baru.',
            'sort_order' => 0,
            'status' => 'published',
        ])->assertRedirect('/admin/faq');

        $this->get('/bantuan?q=FAQ+Baru')
            ->assertOk()
            ->assertSee('Pertanyaan FAQ Baru?')
            ->assertSee('Jawaban FAQ baru.');

        $this->actingAs($this->admin)->put('/admin/faq/'.$faq->id, [
            'faq_category_id' => $layanan->id,
            'question' => 'Pertanyaan FAQ Baru?',
            'answer' => 'Jawaban FAQ baru.',
            'sort_order' => 0,
            'status' => 'published',
        ])->assertRedirect('/admin/faq');

        $faq->refresh();
        $this->assertSame($layanan->id, $faq->faq_category_id);

        $this->get('/bantuan?kategori=akademik&q=FAQ+Baru')
            ->assertOk()
            ->assertSee('FAQ tidak ditemukan');
        $this->get('/bantuan?kategori=layanan-portal&q=FAQ+Baru')
            ->assertOk()
            ->assertSee('Pertanyaan FAQ Baru?');

        $this->actingAs($this->admin)->put('/admin/faq/'.$faq->id, [
            'faq_category_id' => $layanan->id,
            'question' => 'Pertanyaan FAQ Baru?',
            'answer' => 'Jawaban FAQ baru.',
            'sort_order' => 0,
            'status' => 'draft',
        ])->assertRedirect('/admin/faq');
        $this->get('/bantuan?kategori=layanan-portal&q=FAQ+Baru')
            ->assertOk()
            ->assertSee('FAQ tidak ditemukan');

        $this->actingAs($this->admin)->delete('/admin/faq/'.$faq->id)
            ->assertRedirect('/admin/faq')
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
    }

    public function test_validasi_faq_ditolak_tanpa_mengubah_data(): void
    {
        $category = FaqCategory::query()->where('slug', 'akademik')->firstOrFail();
        $jumlah = Faq::query()->count();

        $this->actingAs($this->admin)->post('/admin/faq', [
            'faq_category_id' => 99999,
            'question' => str_repeat('q', 501),
            'answer' => '',
            'sort_order' => 10000,
            'status' => 'arsip',
        ])->assertSessionHasErrors(['faq_category_id', 'question', 'answer', 'sort_order', 'status']);

        $this->actingAs($this->admin)->post('/admin/faq', [
            'faq_category_id' => '',
            'question' => '',
            'answer' => '',
            'sort_order' => -1,
            'status' => '',
        ])->assertSessionHasErrors(['faq_category_id', 'question', 'answer', 'sort_order', 'status']);

        $this->assertSame($jumlah, Faq::query()->count());
        $this->assertSame('Kolom pertanyaan wajib diisi.', session('errors')->first('question'));

        $faq = Faq::query()->where('question', 'Bagaimana cara mengisi KRS?')->firstOrFail();
        $this->actingAs($this->admin)->put('/admin/faq/'.$faq->id, [
            'faq_category_id' => $category->id,
            'question' => '',
            'answer' => '',
            'status' => 'salah',
        ])->assertSessionHasErrors(['question', 'answer', 'status']);

        $this->assertSame('Bagaimana cara mengisi KRS?', $faq->fresh()->question);
    }

    public function test_hapus_kategori_berisi_faq_ditolak_dengan_jumlah_faq(): void
    {
        $category = FaqCategory::query()->where('slug', 'akademik')->firstOrFail();
        $jumlah = Faq::query()->where('faq_category_id', $category->id)->count();

        $this->assertSame(4, $jumlah);

        $response = $this->actingAs($this->admin)->delete('/admin/kategori-faq/'.$category->id);

        $response->assertRedirect('/admin/kategori-faq');
        $response->assertSessionHas('error');
        $pesan = session('error');
        $this->assertStringContainsString((string) $jumlah, $pesan);
        $this->assertStringContainsString("{$jumlah} FAQ", $pesan);
        $this->assertDatabaseHas('faq_categories', ['id' => $category->id]);
        $this->assertSame($jumlah, Faq::query()->where('faq_category_id', $category->id)->count());

        $this->actingAs($this->admin)->get('/admin/kategori-faq')
            ->assertOk()
            ->assertSee('Kategori tidak dapat dihapus');
    }

    public function test_hapus_kategori_berisi_faq_draft_saja_tetap_ditolak_dan_json_422(): void
    {
        $category = FaqCategory::query()->create([
            'name' => 'Kategori Draf',
            'slug' => 'kategori-draf',
            'sort_order' => 10,
        ]);
        Faq::query()->create([
            'faq_category_id' => $category->id,
            'question' => 'Pertanyaan Draf Saja?',
            'answer' => 'Jawaban draf saja.',
            'sort_order' => 0,
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->admin)->deleteJson('/admin/kategori-faq/'.$category->id);

        $response->assertStatus(422);
        $this->assertStringContainsString('1 FAQ', $response->json('message'));
        $this->assertDatabaseHas('faq_categories', ['id' => $category->id]);
        $this->assertSame(1, Faq::query()->where('faq_category_id', $category->id)->count());
    }

    public function test_setelah_semua_faq_dipindahkan_kategori_lama_dapat_dihapus(): void
    {
        $lama = FaqCategory::query()->where('slug', 'akademik')->firstOrFail();
        $tujuan = FaqCategory::query()->create([
            'name' => 'Kategori Tujuan Pindah',
            'slug' => 'kategori-tujuan-pindah',
            'sort_order' => 20,
        ]);

        $faqs = Faq::query()->where('faq_category_id', $lama->id)->get();
        $this->assertGreaterThan(0, $faqs->count());

        foreach ($faqs as $faq) {
            $this->actingAs($this->admin)->put('/admin/faq/'.$faq->id, [
                'faq_category_id' => $tujuan->id,
                'question' => $faq->question,
                'answer' => $faq->answer,
                'sort_order' => $faq->sort_order,
                'status' => $faq->status,
            ])->assertRedirect('/admin/faq');
        }

        $this->assertSame(0, Faq::query()->where('faq_category_id', $lama->id)->count());

        $this->actingAs($this->admin)->delete('/admin/kategori-faq/'.$lama->id)
            ->assertRedirect('/admin/kategori-faq')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('faq_categories', ['id' => $lama->id]);
        $this->assertSame($faqs->count(), Faq::query()->where('faq_category_id', $tujuan->id)->count());
    }

    public function test_foreign_key_faq_restrict_ditegakkan_di_database(): void
    {
        $category = FaqCategory::query()->where('slug', 'akademik')->firstOrFail();

        $this->expectException(QueryException::class);

        $category->delete();
    }

    public function test_kategori_dan_faq_tidak_dikenal_menghasilkan_404(): void
    {
        $this->actingAs($this->admin)->get('/admin/kategori-faq/99999/edit')->assertNotFound();
        $this->actingAs($this->admin)->put('/admin/kategori-faq/99999', [
            'name' => 'X',
            'slug' => 'x',
        ])->assertNotFound();
        $this->actingAs($this->admin)->delete('/admin/kategori-faq/99999')->assertNotFound();
        $this->actingAs($this->admin)->get('/admin/faq/99999/edit')->assertNotFound();
        $this->actingAs($this->admin)->put('/admin/faq/99999', [
            'faq_category_id' => 1,
            'question' => 'X',
            'answer' => 'Y',
            'status' => 'draft',
        ])->assertNotFound();
        $this->actingAs($this->admin)->delete('/admin/faq/99999')->assertNotFound();
    }
}
