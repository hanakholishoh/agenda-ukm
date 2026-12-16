
@extends('layouts.app')

@section('title', 'Edit Agenda')

@section('content')

<div class="container">

    <h1>Edit Agenda Kegiatan</h1>

    <p style="color: #666; margin-bottom: 25px;">
        Perbarui informasi agenda kegiatan UKM Kreatif.
    </p>

    {{-- Ringkasan kesalahan validasi --}}
    @if ($errors->any())
        <div style="background: #fce8e8; color: #b42318; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            <strong>Data belum berhasil diperbarui.</strong>
            <ul style="margin-bottom: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('agenda.update', $agenda->id_agenda) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Agenda</label>

            <input type="text"
                   value="{{ $agenda->id_agenda }}"
                   disabled>
        </div>

        <div class="form-group">
            <label>Nama Kegiatan</label>

            <input type="text"
                   name="nama_kegiatan"
                   value="{{ old('nama_kegiatan', $agenda->nama_kegiatan) }}"
                   required>

            @error('nama_kegiatan')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Jenis Agenda</label>

            <select name="jenis_agenda_id" id="jenis_agenda" required>
                <option value="">-- Pilih Jenis Agenda --</option>

                @foreach($jenisAgendas as $jenis)
                    <option value="{{ $jenis->id }}"
                        {{ old('jenis_agenda_id', $agenda->jenis_agenda_id) == $jenis->id ? 'selected' : '' }}>
                        {{ $jenis->nama_jenis }}
                    </option>
                @endforeach
            </select>

            @error('jenis_agenda_id')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Kegiatan</label>

            <input type="date"
                   name="tanggal"
                   value="{{ old('tanggal', $agenda->tanggal) }}"
                   required>

            @error('tanggal')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Lokasi Kegiatan</label>

            <input type="text"
                   name="lokasi"
                   value="{{ old('lokasi', $agenda->lokasi) }}"
                   required>

            @error('lokasi')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <!-- FORM WORKSHOP -->
        <div id="form-workshop" style="display: none;">

            <h3>Informasi Workshop</h3>

            <div class="form-group">
                <label>Materi Workshop</label>

                <input type="text"
                       name="materi"
                       value="{{ old('materi', $agenda->materi ?? '') }}">

                @error('materi')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Pemateri</label>

                <input type="text"
                       name="pemateri"
                       value="{{ old('pemateri', $agenda->pemateri ?? '') }}">

                @error('pemateri')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <!-- FORM PAMERAN -->
        <div id="form-pameran" style="display: none;">

            <h3>Informasi Pameran Karya</h3>

            <div class="form-group">
                <label>Tema Pameran</label>

                <input type="text"
                       name="tema"
                       value="{{ old('tema', $agenda->tema ?? '') }}">

                @error('tema')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Jumlah Karya</label>

                <input type="number"
                       name="jumlah_karya"
                       min="1"
                       value="{{ old('jumlah_karya', $agenda->jumlah_karya ?? '') }}">

                @error('jumlah_karya')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <!-- FORM KEPANITIAAN -->
        <div id="form-kepanitiaan" style="display: none;">

            <h3>Informasi Kepanitiaan</h3>

            <div class="form-group">
                <label>Divisi</label>

                <input type="text"
                       name="divisi"
                       value="{{ old('divisi', $agenda->divisi ?? '') }}">

                @error('divisi')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Pembahasan</label>

                <textarea name="pembahasan">{{ old('pembahasan', $agenda->pembahasan ?? '') }}</textarea>

                @error('pembahasan')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <h3>Status Agenda</h3>

        <div class="form-group">
            <label>Status</label>

            <select name="status" id="status" required>

                <option value="Direncanakan"
                    {{ old('status', $agenda->status) == 'Direncanakan' ? 'selected' : '' }}>
                    Direncanakan
                </option>

                <option value="Selesai"
                    {{ old('status', $agenda->status) == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

                <option value="Dibatalkan"
                    {{ old('status', $agenda->status) == 'Dibatalkan' ? 'selected' : '' }}>
                    Dibatalkan
                </option>

            </select>

            @error('status')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div id="form-pembatalan" style="display: none;">

            <div class="form-group">
                <label>Alasan Pembatalan</label>

                <textarea name="alasan_pembatalan"
                          placeholder="Masukkan alasan pembatalan">{{ old('alasan_pembatalan', $agenda->alasan_pembatalan ?? '') }}</textarea>

                @error('alasan_pembatalan')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <button type="submit" class="btn">
            Simpan Perubahan
        </button>

        <a href="{{ route('agenda.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const jenisAgenda = document.getElementById('jenis_agenda');
    const statusAgenda = document.getElementById('status');

    function tampilkanForm() {

        document.getElementById('form-workshop').style.display = 'none';
        document.getElementById('form-pameran').style.display = 'none';
        document.getElementById('form-kepanitiaan').style.display = 'none';

        const jenisTerpilih = jenisAgenda.options[jenisAgenda.selectedIndex]?.text;

        if (jenisTerpilih === 'Workshop') {
            document.getElementById('form-workshop').style.display = 'block';
        }

        else if (jenisTerpilih === 'Pameran Karya') {
            document.getElementById('form-pameran').style.display = 'block';
        }

        else if (jenisTerpilih === 'Kepanitiaan') {
            document.getElementById('form-kepanitiaan').style.display = 'block';
        }
    }

    function tampilkanPembatalan() {

        document.getElementById('form-pembatalan').style.display =
            statusAgenda.value === 'Dibatalkan' ? 'block' : 'none';
    }

    jenisAgenda.addEventListener('change', tampilkanForm);
    statusAgenda.addEventListener('change', tampilkanPembatalan);

    tampilkanForm();
    tampilkanPembatalan();

});
</script>

@endsection
