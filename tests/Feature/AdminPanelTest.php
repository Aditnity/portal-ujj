<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    public function test_halaman_login_admin_dapat_ditampilkan(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Masuk Panel Admin')
            ->assertSee('Universitas Jarak Jauh')
            ->assertDontSee('Lupa password')
            ->assertDontSee('Ingat saya');
    }

    public function test_dashboard_admin_menampilkan_ringkasan_data_contoh(): void
    {
        $this->get('/admin')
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

    public function test_semua_halaman_daftar_admin_tampil_dengan_data_contoh(): void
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
            $response = $this->get($url)->assertOk();

            foreach ($teks as $potongan) {
                $response->assertSee($potongan);
            }
        }
    }

    public function test_semua_form_tambah_dan_ubah_admin_dapat_ditampilkan(): void
    {
        $create = [
            '/admin/berita/create' => 'Tambah Berita',
            '/admin/halaman/create' => 'Tambah Halaman',
            '/admin/program-studi/create' => 'Tambah Program Studi',
            '/admin/fasilitas/create' => 'Tambah Fasilitas',
            '/admin/hero-slide/create' => 'Tambah Hero Slide',
            '/admin/testimoni/create' => 'Tambah Testimoni',
            '/admin/site-link/create' => 'Tambah Tautan Situs',
            '/admin/kategori-faq/create' => 'Tambah Kategori FAQ',
            '/admin/faq/create' => 'Tambah FAQ',
        ];

        foreach ($create as $url => $judul) {
            $this->get($url)
                ->assertOk()
                ->assertSee($judul)
                ->assertSee('name="_token"', false);
        }

        $edit = [
            '/admin/berita/1/edit' => ['Ubah Berita', 'Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka'],
            '/admin/halaman/1/edit' => ['Ubah Halaman', 'Portal Akademik'],
            '/admin/program-studi/2/edit' => ['Ubah Program Studi', 'Manajemen'],
            '/admin/fasilitas/2/edit' => ['Ubah Fasilitas', 'Laboratorium Komputer Virtual'],
            '/admin/hero-slide/2/edit' => ['Ubah Hero Slide', 'Kampus yang Terhubung dengan Anda'],
            '/admin/testimoni/2/edit' => ['Ubah Testimoni', 'Dimas Prasetyo'],
            '/admin/site-link/2/edit' => ['Ubah Tautan Situs', 'Perpustakaan Digital'],
            '/admin/kategori-faq/2/edit' => ['Ubah Kategori FAQ', 'Administrasi'],
            '/admin/faq/2/edit' => ['Ubah FAQ', 'Bagaimana cara mengajukan cuti akademik?'],
        ];

        foreach ($edit as $url => $teks) {
            $response = $this->get($url)->assertOk();

            foreach ($teks as $potongan) {
                $response->assertSee($potongan);
            }
        }
    }

    public function test_data_admin_tidak_terdaftar_menghasilkan_404(): void
    {
        $this->get('/admin/berita/999/edit')->assertNotFound();
        $this->get('/admin/kategori-faq/999/edit')->assertNotFound();
        $this->get('/admin/faq/999/edit')->assertNotFound();
    }
}
