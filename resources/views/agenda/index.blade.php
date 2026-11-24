
@extends('layouts.app')

@section('title', 'Daftar Agenda')

@section('content')

<div class="container">

    <h1>Daftar Agenda Kegiatan</h1>

    <p style="margin-bottom: 20px; color: #666;">
        Berikut merupakan daftar agenda kegiatan UKM Kreatif.
    </p>

    <a href="{{ route('agenda.create') }}" class="btn"
       style="margin-bottom: 20px;">
        + Tambah Agenda
    </a>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(count($agendas) > 0)

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">

                <thead>
                    <tr style="background: #e8eff8; color: #233f70;">
                        <th style="padding: 12px;">Kode</th>
                        <th style="padding: 12px;">Nama Kegiatan</th>
                        <th style="padding: 12px;">Jenis</th>
                        <th style="padding: 12px;">Tanggal</th>
                        <th style="padding: 12px;">Lokasi</th>
                        <th style="padding: 12px;">Informasi Tambahan</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($agendas as $agenda)

                        <tr style="border-bottom: 1px solid #ddd;">

                            <td style="padding: 12px;">
                                {{ $agenda['id_agenda'] ?? '-' }}
                            </td>

                            <td style="padding: 12px;">
                                {{ $agenda['nama_kegiatan'] ?? '-' }}
                            </td>

                            <td style="padding: 12px;">
                                {{ $agenda['jenis_agenda'] ?? '-' }}
                            </td>

                            <td style="padding: 12px;">
                                {{ $agenda['tanggal'] ?? '-' }}
                            </td>

                            <td style="padding: 12px;">
                                {{ $agenda['lokasi'] ?? '-' }}
                            </td>

                            <td style="padding: 12px;">

                                @if(($agenda['jenis_agenda'] ?? '') === 'Workshop')

                                    <strong>Materi:</strong>
                                    {{ $agenda['materi'] ?? '-' }}

                                    <br>

                                    <strong>Pemateri:</strong>
                                    {{ $agenda['pemateri'] ?? '-' }}

                                @elseif(($agenda['jenis_agenda'] ?? '') === 'Pameran Karya')

                                    <strong>Tema:</strong>
                                    {{ $agenda['tema'] ?? '-' }}

                                    <br>

                                    <strong>Jumlah Karya:</strong>
                                    {{ $agenda['jumlah_karya'] ?? '-' }}

                                @elseif(($agenda['jenis_agenda'] ?? '') === 'Kepanitiaan')

                                    <strong>Divisi:</strong>
                                    {{ $agenda['divisi'] ?? '-' }}

                                    <br>

                                    <strong>Pembahasan:</strong>
                                    {{ $agenda['pembahasan'] ?? '-' }}

                                @else
                                    -
                                @endif

                            </td>

                            <td style="padding: 12px;">
                                {{ $agenda['status'] ?? 'Direncanakan' }}
                            </td>

                            <td style="padding: 12px; white-space: nowrap;">

                                <a href="{{ route('agenda.show', $agenda['id_agenda']) }}">
                                    Detail
                                </a>

                                |

                                <a href="{{ route('agenda.edit', $agenda['id_agenda']) }}">
                                    Edit
                                </a>

                                |

                                <form action="{{ route('agenda.destroy', $agenda['id_agenda']) }}"
                                      method="POST"
                                      style="display: inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus agenda ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="border: none; background: none; color: red; cursor: pointer;">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

    @else

        <div style="text-align: center; padding: 40px;">
            <h3>Belum Ada Agenda</h3>

            <p style="color: #777; margin: 10px 0;">
                Silakan tambahkan agenda kegiatan UKM Kreatif.
            </p>

            <a href="{{ route('agenda.create') }}" class="btn">
                Tambah Agenda
            </a>
        </div>

    @endif

</div>

@endsection
