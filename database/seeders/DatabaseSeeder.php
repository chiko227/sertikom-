<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed data awal aplikasi.
     *
     * Akun Admin  → email: admin@admin.com   | password: admin123
     * Akun Dummy  → email: user@example.com  | password: user1234
     */
    public function run(): void
    {
        // ── 1. Akun ADMIN (login langsung, tidak perlu register) ──────────────
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name'              => 'Administrator',
                'password'          => Hash::make('admin123'),
                'role'              => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // ── 2. Akun MASYARAKAT dummy untuk testing ────────────────────────────
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'              => 'Budi Santoso',
                'password'          => Hash::make('user1234'),
                'role'              => 'masyarakat',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Seeder berhasil!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin',      'admin@admin.com',  'admin123'],
                ['Masyarakat', 'user@example.com', 'user1234'],
            ]
        );
    }
}