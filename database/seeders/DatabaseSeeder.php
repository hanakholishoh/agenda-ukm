<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Membuat user jika belum tersedia
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User']
        );

        // Menjalankan seeder jenis agenda dan agenda
        $this->call([
            JenisAgendaSeeder::class,
            AgendaSeeder::class,
        ]);
    }
}