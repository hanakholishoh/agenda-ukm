
@extends('layouts.app')

@section('title', 'Tambah Agenda')

@section('content')

<div class="container">

    <h1>Tambah Agenda Kegiatan</h1>

    <p style="color: #666; margin-bottom: 25px;">
        Masukkan informasi kegiatan UKM Kreatif yang akan ditambahkan.
    </p>

    {{-- Pesan kesalahan validasi --}}
    @if ($errors->any())
        <div style="background: #fce8e8; color: #b42318; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            <strong>Data belum berhasil disimpan.</strong>
            <ul style="margin-bottom: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('agenda.store') }}" method="POST">

        @csrf

        <div class="form-group">
            <label>Kode Agenda</label>
            <input type="text"
                   name="id_agenda"
                   value="{{ old('id_agenda') }}"
                   placeholder="Contoh: UKM-004"
                   required>

            @error('id_agenda')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Nama Kegiatan</label>
            <input type="text"
                   name="nama_kegiatan"
                   value="{{ old('nama_kegiatan') }}"
                   placeholder="Masukkan nama kegiatan"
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
                        {{ old('jenis_agenda_id') == $jenis->id ? 'selected' : '' }}>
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
                   value="{{ old('tanggal') }}"
                   required>

            @error('tanggal')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Lokasi Kegiatan</label>
            <input type="text"
                   name="lokasi"
                   value="{{ old('lokasi') }}"
                   placeholder="Masukkan lokasi kegiatan"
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
                       value="{{ old('materi') }}"
                       placeholder="Masukkan materi workshop">

                @error('materi')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Pemateri</label>
                <input type="text"
                       name="pemateri"
                       value="{{ old('pemateri') }}"
                       placeholder="Masukkan nama pemateri">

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
                       value="{{ old('tema') }}"
                       placeholder="Masukkan tema pameran">

                @error('tema')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Jumlah Karya</label>
                <input type="number"
                       name="jumlah_karya"
                       value="{{ old('jumlah_karya') }}"
                       min="1"
                       placeholder="Masukkan jumlah karya">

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
                       value="{{ old('divisi') }}"
                       placeholder="Contoh: Acara dan Publikasi">

                @error('divisi')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Pembahasan</label>
                <textarea name="pembahasan"
                          placeholder="Masukkan pembahasan kegiatan">{{ old('pembahasan') }}</textarea>

                @error('pembahasan')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div style="margin-top: 25px; display: flex; gap: 10px; flex-wrap: wrap;">

            <button type="submit" class="btn">
                Simpan Agenda
            </button>

            <a href="{{ route('agenda.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const jenisAgenda = document.getElementById('jenis_agenda');

    const formWorkshop = document.getElementById('form-workshop');
    const formPameran = document.getElementById('form-pameran');
    const formKepanitiaan = document.getElementById('form-kepanitiaan');

    function tampilkanForm() {

        formWorkshop.style.display = 'none';
        formPameran.style.display = 'none';
        formKepanitiaan.style.display = 'none';

        const jenisTerpilih = jenisAgenda.options[jenisAgenda.selectedIndex]?.text;

        if (jenisTerpilih === 'Workshop') {
            formWorkshop.style.display = 'block';
        }

        else if (jenisTerpilih === 'Pameran Karya') {
            formPameran.style.display = 'block';
        }

        else if (jenisTerpilih === 'Kepanitiaan') {
            formKepanitiaan.style.display = 'block';
        }
    }

    jenisAgenda.addEventListener('change', tampilkanForm);

    tampilkanForm();

});
</script>

@endsection
