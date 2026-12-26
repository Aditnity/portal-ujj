<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = Str::lower(trim((string) config('admin.email')));
        $password = (string) config('admin.password');

        if ($email === '' || $password === '') {
            throw new RuntimeException('ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di environment sebelum menjalankan seeder.');
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin Universitas Jarak Jauh',
                'password' => Hash::make($password),
                'is_admin' => true,
            ]
        );

        $this->call(KontenSeeder::class);
    }
}
