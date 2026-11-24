
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<div class="container">

    <div style="padding: 20px 5px 30px;">

        <h1>Selamat Datang di Sistem Agenda UKM Kreatif</h1>

        <p style="color: #666; font-size: 16px;">
            Sistem ini digunakan untuk mengelola dan memantau
            berbagai kegiatan UKM Kreatif, mulai dari workshop,
            pameran karya, hingga kegiatan kepanitiaan.
        </p>

        <div style="margin-top: 25px;">
            <a href="{{ route('agenda.index') }}" class="btn">
                Lihat Daftar Agenda
            </a>

            <a href="{{ route('agenda.create') }}"
               class="btn btn-secondary">
                + Tambah Agenda
            </a>
        </div>

    </div>

    <h3>Informasi Agenda</h3>

    <div style="display: grid;
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                gap: 18px;
                margin-top: 20px;">

        <div style="background: #e8eff8; padding: 22px; border-radius: 10px;">
            <p>Total Agenda</p>
            <h2 style="color: #233f70; font-size: 30px;">
                {{ count($agendas) }}
            </h2>
        </div>

        <div style="background: #e8eff8; padding: 22px; border-radius: 10px;">
            <p>Direncanakan</p>
            <h2 style="color: #233f70; font-size: 30px;">
                {{ collect($agendas)->where('status', 'Direncanakan')->count() }}
            </h2>
        </div>

        <div style="background: #e8eff8; padding: 22px; border-radius: 10px;">
            <p>Selesai</p>
            <h2 style="color: #233f70; font-size: 30px;">
                {{ collect($agendas)->where('status', 'Selesai')->count() }}
            </h2>
        </div>

        <div style="background: #e8eff8; padding: 22px; border-radius: 10px;">
            <p>Dibatalkan</p>
            <h2 style="color: #233f70; font-size: 30px;">
                {{ collect($agendas)->where('status', 'Dibatalkan')->count() }}
            </h2>
        </div>

    </div>

    <h3 style="margin-top: 35px;">Jenis Kegiatan UKM Kreatif</h3>

    <div style="display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 18px;
                margin-top: 20px;">

        <div class="container">
            <h3>Workshop</h3>
            <p>Agenda kegiatan pelatihan dan pengembangan keterampilan anggota.</p>
        </div>

        <div class="container">
            <h3>Pameran Karya</h3>
            <p>Agenda untuk menampilkan hasil kreativitas dan karya anggota.</p>
        </div>

        <div class="container">
            <h3>Kepanitiaan</h3>
            <p>Agenda koordinasi dan pembahasan pelaksanaan kegiatan organisasi.</p>
        </div>

    </div>

</div>

@endsection
