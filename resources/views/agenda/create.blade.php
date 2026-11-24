
@extends('layouts.app')

@section('title', 'Tambah Agenda')

@section('content')

<div class="container">

    <h1>Tambah Agenda Kegiatan</h1>

    <p style="color: #666; margin-bottom: 25px;">
        Masukkan informasi kegiatan UKM Kreatif yang akan ditambahkan.
    </p>

    <form action="{{ route('agenda.store') }}" method="POST">

        @csrf

        <div class="form-group">
            <label>Kode Agenda</label>
            <input type="text"
                   name="id_agenda"
                   value="{{ old('id_agenda') }}"
                   placeholder="Contoh: UKM-004"
                   required>
        </div>

        <div class="form-group">
            <label>Nama Kegiatan</label>
            <input type="text"
                   name="nama_kegiatan"
                   value="{{ old('nama_kegiatan') }}"
                   placeholder="Masukkan nama kegiatan"
                   required>
        </div>

        <div class="form-group">
            <label>Jenis Agenda</label>

            <select name="jenis_agenda" id="jenis_agenda" required>
                <option value="">-- Pilih Jenis Agenda --</option>

                @foreach(['Workshop', 'Pameran Karya', 'Kepanitiaan'] as $jenis)
                    <option value="{{ $jenis }}"
                        {{ old('jenis_agenda') == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Kegiatan</label>
            <input type="date"
                   name="tanggal"
                   value="{{ old('tanggal') }}"
                   required>
        </div>

        <div class="form-group">
            <label>Lokasi Kegiatan</label>
            <input type="text"
                   name="lokasi"
                   value="{{ old('lokasi') }}"
                   placeholder="Masukkan lokasi kegiatan"
                   required>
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
            </div>

            <div class="form-group">
                <label>Pemateri</label>
                <input type="text"
                       name="pemateri"
                       value="{{ old('pemateri') }}"
                       placeholder="Masukkan nama pemateri">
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
            </div>

            <div class="form-group">
                <label>Jumlah Karya</label>
                <input type="number"
                       name="jumlah_karya"
                       value="{{ old('jumlah_karya') }}"
                       min="1"
                       placeholder="Masukkan jumlah karya">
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
            </div>

            <div class="form-group">
                <label>Pembahasan</label>
                <textarea name="pembahasan"
                          placeholder="Masukkan pembahasan kegiatan">{{ old('pembahasan') }}</textarea>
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

        if (jenisAgenda.value === 'Workshop') {
            formWorkshop.style.display = 'block';
        }

        else if (jenisAgenda.value === 'Pameran Karya') {
            formPameran.style.display = 'block';
        }

        else if (jenisAgenda.value === 'Kepanitiaan') {
            formKepanitiaan.style.display = 'block';
        }
    }

    jenisAgenda.addEventListener('change', tampilkanForm);

    tampilkanForm();

});
</script>

@endsection
