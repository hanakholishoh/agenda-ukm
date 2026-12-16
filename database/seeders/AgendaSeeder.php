<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agenda;
use App\Models\JenisAgenda;

class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        $workshop = JenisAgenda::where('nama_jenis', 'Workshop')->firstOrFail();
        $pameran = JenisAgenda::where('nama_jenis', 'Pameran Karya')->firstOrFail();
        $kepanitiaan = JenisAgenda::where('nama_jenis', 'Kepanitiaan')->firstOrFail();

        Agenda::updateOrCreate(
            ['id_agenda' => 'AGD001'],
            [
                'nama_kegiatan' => 'Workshop Desain Grafis',
                'jenis_agenda' => 'Workshop',
                'jenis_agenda_id' => $workshop->id,
                'tanggal' => '2026-12-15',
                'lokasi' => 'Lab Komputer',
                'materi' => 'Dasar-dasar desain grafis',
                'pemateri' => 'Budi Santoso',
                'status' => 'Direncanakan',
            ]
        );

        Agenda::updateOrCreate(
            ['id_agenda' => 'AGD002'],
            [
                'nama_kegiatan' => 'Pameran Karya Mahasiswa',
                'jenis_agenda' => 'Pameran Karya',
                'jenis_agenda_id' => $pameran->id,
                'tanggal' => '2026-12-20',
                'lokasi' => 'Aula Kampus',
                'tema' => 'Kreativitas Mahasiswa',
                'jumlah_karya' => 15,
                'status' => 'Direncanakan',
            ]
        );

        Agenda::updateOrCreate(
            ['id_agenda' => 'AGD003'],
            [
                'nama_kegiatan' => 'Rapat Kepanitiaan',
                'jenis_agenda' => 'Kepanitiaan',
                'jenis_agenda_id' => $kepanitiaan->id,
                'tanggal' => '2026-12-22',
                'lokasi' => 'Ruang Organisasi',
                'divisi' => 'Acara',
                'pembahasan' => 'Persiapan kegiatan UKM',
                'status' => 'Direncanakan',
            ]
        );
    }
}