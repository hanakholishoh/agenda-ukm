<?php

namespace Database\Seeders;

use App\Models\JenisAgenda;
use Illuminate\Database\Seeder;

class JenisAgendaSeeder extends Seeder
{
    public function run(): void
    {
        JenisAgenda::firstOrCreate(
            ['nama_jenis' => 'Workshop'],
            ['deskripsi' => 'Kegiatan pelatihan dan pembelajaran keterampilan']
        );

        JenisAgenda::firstOrCreate(
            ['nama_jenis' => 'Pameran Karya'],
            ['deskripsi' => 'Kegiatan menampilkan hasil karya mahasiswa']
        );

        JenisAgenda::firstOrCreate(
            ['nama_jenis' => 'Kepanitiaan'],
            ['deskripsi' => 'Kegiatan rapat dan koordinasi kepanitiaan']
        );
    }
}