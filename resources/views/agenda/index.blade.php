
@extends('layouts.app')

@section('title', 'Daftar Agenda')

@section('content')

<style>
    .agenda-container {
        width: 100%;
    }

    .agenda-description {
        color: #666;
        margin-bottom: 20px;
    }

    .agenda-search-box {
        background: #f5f7fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .agenda-form-row {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: end;
    }

    .agenda-form-group {
        flex: 1;
        min-width: 180px;
    }

    .agenda-form-group.search {
        flex: 2;
    }

    .agenda-form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #233f70;
    }

    .agenda-form-group input,
    .agenda-form-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #d6dce5;
        border-radius: 7px;
        background: white;
    }

    .agenda-test-box {
        background: #fff8f0;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        border: 1px solid #f0d9bd;
    }

    .agenda-test-box h3 {
        color: #233f70;
        margin-bottom: 10px;
    }

    .agenda-test-box p {
        color: #666;
        margin-bottom: 15px;
    }

    .agenda-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e1e6ee;
        border-radius: 10px;
    }

    .agenda-table {
        width: 100%;
        min-width: 1100px;
        border-collapse: collapse;
        background: white;
    }

    .agenda-table thead {
        background: #e8eff8;
        color: #233f70;
    }

    .agenda-table th {
        padding: 14px 12px;
        text-align: left;
        white-space: nowrap;
    }

    .agenda-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #e5e9f0;
        vertical-align: top;
    }

    .agenda-table tbody tr:hover {
        background: #f8faff;
    }

    .agenda-actions {
        white-space: nowrap;
    }

    .agenda-actions a {
        text-decoration: none;
        color: #233f70;
        font-weight: 600;
    }

    .agenda-actions a:hover {
        text-decoration: underline;
    }

    .agenda-delete-button {
        border: none;
        background: none;
        color: #b42318;
        cursor: pointer;
        font-weight: 600;
        padding: 0;
    }

    .agenda-delete-button:hover {
        text-decoration: underline;
    }

    .agenda-pagination {
        display: flex;
        justify-content: center;
        margin-top: 25px;
        width: 100%;
    }

    .agenda-pagination nav {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .agenda-pagination nav > div:first-child {
        text-align: center;
        color: #666;
        font-size: 14px;
    }

    .agenda-pagination ul.pagination {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .agenda-pagination .page-item {
        list-style: none;
    }

    .agenda-pagination .page-link {
        display: block;
        padding: 8px 13px;
        border: 1px solid #d6dce5;
        border-radius: 7px;
        color: #233f70;
        text-decoration: none;
        background: white;
        transition: 0.2s;
    }

    .agenda-pagination .page-link:hover {
        background: #e8eff8;
    }

    .agenda-pagination .page-item.active .page-link {
        background: #233f70;
        border-color: #233f70;
        color: white;
    }

    .agenda-pagination .page-item.disabled .page-link {
        color: #aaa;
        background: #f5f5f5;
        cursor: not-allowed;
    }

    .agenda-empty {
        text-align: center;
        padding: 40px;
        background: #f8faff;
        border-radius: 10px;
    }

    @media (max-width: 600px) {
        .agenda-form-row {
            flex-direction: column;
            align-items: stretch;
        }

        .agenda-form-group {
            width: 100%;
        }

        .agenda-pagination .page-link {
            padding: 7px 10px;
        }
    }
</style>

<div class="container agenda-container">

    <h1>Daftar Agenda Kegiatan</h1>

    <p class="agenda-description">
        Berikut merupakan daftar agenda kegiatan UKM Kreatif.
    </p>

    <a href="{{ route('agenda.create') }}" class="btn"
       style="margin-bottom: 20px;">
        + Tambah Agenda
    </a>

    {{-- Pesan validasi --}}
    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Form pencarian dan filter --}}
    <div class="agenda-search-box">

        <form action="{{ route('agenda.index') }}" method="GET">

            <div class="agenda-form-row">

                <div class="agenda-form-group search">
                    <label for="search">Cari Agenda</label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode, nama kegiatan, atau lokasi..."
                    >
                </div>

                <div class="agenda-form-group">
                    <label for="jenis_agenda_id">
                        Filter Jenis Agenda
                    </label>

                    <select name="jenis_agenda_id" id="jenis_agenda_id">
                        <option value="">Semua Jenis Agenda</option>

                        @foreach($jenisAgendas as $jenis)
                            <option
                                value="{{ $jenis->id }}"
                                {{ request('jenis_agenda_id') == $jenis->id ? 'selected' : '' }}
                            >
                                {{ $jenis->nama_jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="display: flex; gap: 8px;">
                    <button type="submit" class="btn">Cari</button>

                    <a href="{{ route('agenda.index') }}"
                       class="btn"
                       style="background: #777;">
                        Reset
                    </a>
                </div>

            </div>

        </form>

    </div>

    {{-- Pengujian penghapusan jenis agenda --}}
    <div class="agenda-test-box">

        <h3>Pengujian Penghapusan Jenis Agenda</h3>

        <p>
            Pilih jenis agenda yang masih digunakan untuk menguji
            penanganan kesalahan penghapusan.
        </p>

        <form
            action="{{ url('/jenis-agenda') }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menguji penghapusan jenis agenda ini?')"
        >

            @csrf
            @method('DELETE')

            <select
                id="pilihJenisAgenda"
                required
                style="padding: 10px; min-width: 220px;"
                data-base-url="{{ url('/jenis-agenda') }}"
                onchange="this.form.action = this.dataset.baseUrl + '/' + this.value;"
            >
                <option value="">Pilih Jenis Agenda</option>

                @foreach($jenisAgendas as $jenis)
                    @if($jenis->agendas()->exists())
                        <option value="{{ $jenis->id }}">
                            {{ $jenis->nama_jenis }}
                        </option>
                    @endif
                @endforeach

            </select>

            <button
                type="submit"
                class="btn"
                style="background: #b42318; margin-left: 8px;"
            >
                Uji Penghapusan
            </button>

        </form>

    </div>

    {{-- Informasi jumlah data --}}
    <p style="margin-bottom: 15px; color: #666;">
        Menampilkan {{ $agendas->firstItem() ?? 0 }}
        sampai {{ $agendas->lastItem() ?? 0 }}
        dari {{ $agendas->total() }} agenda.
    </p>

    @if($agendas->count() > 0)

        <div class="agenda-table-wrapper">

            <table class="agenda-table">

                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kegiatan</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Informasi Tambahan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($agendas as $agenda)

                        <tr>

                            <td>{{ $agenda->id_agenda ?? '-' }}</td>

                            <td>{{ $agenda->nama_kegiatan ?? '-' }}</td>

                            <td>
                                {{ $agenda->jenisAgenda->nama_jenis ?? '-' }}
                            </td>

                            <td>{{ $agenda->tanggal ?? '-' }}</td>

                            <td>{{ $agenda->lokasi ?? '-' }}</td>

                            <td>
                                @if(($agenda->jenisAgenda->nama_jenis ?? '') === 'Workshop')

                                    <strong>Materi:</strong>
                                    {{ $agenda->materi ?? '-' }}

                                    <br>

                                    <strong>Pemateri:</strong>
                                    {{ $agenda->pemateri ?? '-' }}

                                @elseif(($agenda->jenisAgenda->nama_jenis ?? '') === 'Pameran Karya')

                                    <strong>Tema:</strong>
                                    {{ $agenda->tema ?? '-' }}

                                    <br>

                                    <strong>Jumlah Karya:</strong>
                                    {{ $agenda->jumlah_karya ?? '-' }}

                                @elseif(($agenda->jenisAgenda->nama_jenis ?? '') === 'Kepanitiaan')

                                    <strong>Divisi:</strong>
                                    {{ $agenda->divisi ?? '-' }}

                                    <br>

                                    <strong>Pembahasan:</strong>
                                    {{ $agenda->pembahasan ?? '-' }}

                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $agenda->status ?? 'Direncanakan' }}
                            </td>

                            <td class="agenda-actions">

                                <a href="{{ route('agenda.show', $agenda->id_agenda) }}">
                                    Detail
                                </a>

                                |

                                <a href="{{ route('agenda.edit', $agenda->id_agenda) }}">
                                    Edit
                                </a>

                                |

                                <form
                                    action="{{ route('agenda.destroy', $agenda->id_agenda) }}"
                                    method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus agenda ini?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="agenda-delete-button"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        {{-- Navigasi pagination Bootstrap 5 --}}
        <div class="agenda-pagination">
            {{ $agendas->links('pagination::bootstrap-5') }}
        </div>

    @else

        <div class="agenda-empty">

            <h3>Agenda Tidak Ditemukan</h3>

            <p style="color: #777; margin: 10px 0;">
                Tidak ada agenda yang sesuai dengan pencarian atau filter.
            </p>

            <a href="{{ route('agenda.index') }}" class="btn">
                Reset Pencarian
            </a>

        </div>

    @endif

</div>

@endsection
