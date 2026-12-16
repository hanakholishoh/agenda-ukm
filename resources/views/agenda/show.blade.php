
@extends('layouts.app')

@section('title', 'Detail Agenda')

@section('content')

<div class="container">

    <h1>Detail Agenda Kegiatan</h1>

    <p style="color: #666; margin-bottom: 20px;">
        Informasi lengkap agenda kegiatan UKM Kreatif.
    </p>

    <div class="detail-row">
        <strong>Kode Agenda</strong>
        {{ $agenda->id_agenda }}
    </div>

    <div class="detail-row">
        <strong>Nama Kegiatan</strong>
        {{ $agenda->nama_kegiatan }}
    </div>

    <div class="detail-row">
        <strong>Jenis Agenda</strong>
        {{ $agenda->jenisAgenda->nama_jenis ?? '-' }}
    </div>

    <div class="detail-row">
        <strong>Tanggal</strong>
        {{ $agenda->tanggal }}
    </div>

    <div class="detail-row">
        <strong>Lokasi</strong>
        {{ $agenda->lokasi }}
    </div>

    @if(($agenda->jenisAgenda->nama_jenis ?? '') === 'Workshop')

        <div class="detail-row">
            <strong>Materi Workshop</strong>
            {{ $agenda->materi ?? '-' }}
        </div>

        <div class="detail-row">
            <strong>Pemateri</strong>
            {{ $agenda->pemateri ?? '-' }}
        </div>

    @elseif(($agenda->jenisAgenda->nama_jenis ?? '') === 'Pameran Karya')

        <div class="detail-row">
            <strong>Tema Pameran</strong>
            {{ $agenda->tema ?? '-' }}
        </div>

        <div class="detail-row">
            <strong>Jumlah Karya</strong>
            {{ $agenda->jumlah_karya ?? '-' }}
        </div>

    @elseif(($agenda->jenisAgenda->nama_jenis ?? '') === 'Kepanitiaan')

        <div class="detail-row">
            <strong>Divisi</strong>
            {{ $agenda->divisi ?? '-' }}
        </div>

        <div class="detail-row">
            <strong>Pembahasan</strong>
            {{ $agenda->pembahasan ?? '-' }}
        </div>

    @endif

    <div class="detail-row">
        <strong>Status Agenda</strong>
        <span class="badge">{{ $agenda->status }}</span>
    </div>

    @if($agenda->status === 'Dibatalkan')

        <div class="detail-row">
            <strong>Alasan Pembatalan</strong>
            {{ $agenda->alasan_pembatalan ?? '-' }}
        </div>

    @endif

    <div style="margin-top: 25px;">

        <a href="{{ route('agenda.edit', $agenda->id_agenda) }}"
           class="btn">
            Edit Agenda
        </a>

        <a href="{{ route('agenda.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </div>

</div>

@endsection
