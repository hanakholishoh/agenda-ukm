
@extends('layouts.app')

@section('title', 'Edit Agenda')

@section('content')

<div class="container">

    <h1>Edit Agenda Kegiatan</h1>

    <p style="color: #666; margin-bottom: 25px;">
        Perbarui informasi agenda kegiatan UKM Kreatif.
    </p>

    <form action="{{ route('agenda.update', $agenda['id_agenda']) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Agenda</label>

            <input type="text"
                   value="{{ $agenda['id_agenda'] }}"
                   disabled>
        </div>

        <div class="form-group">
            <label>Nama Kegiatan</label>

            <input type="text"
                   name="nama_kegiatan"
                   value="{{ old('nama_kegiatan', $agenda['nama_kegiatan']) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Jenis Agenda</label>

            <select name="jenis_agenda" id="jenis_agenda" required>

                <option value="Workshop"
                    {{ old('jenis_agenda', $agenda['jenis_agenda']) == 'Workshop' ? 'selected' : '' }}>
                    Workshop
                </option>

                <option value="Pameran Karya"
                    {{ old('jenis_agenda', $agenda['jenis_agenda']) == 'Pameran Karya' ? 'selected' : '' }}>
                    Pameran Karya
                </option>

                <option value="Kepanitiaan"
                    {{ old('jenis_agenda', $agenda['jenis_agenda']) == 'Kepanitiaan' ? 'selected' : '' }}>
                    Kepanitiaan
                </option>

            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Kegiatan</label>

            <input type="date"
                   name="tanggal"
                   value="{{ old('tanggal', $agenda['tanggal']) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Lokasi Kegiatan</label>

            <input type="text"
                   name="lokasi"
                   value="{{ old('lokasi', $agenda['lokasi']) }}"
                   required>
        </div>

        <div id="form-workshop" style="display: none;">

            <h3>Informasi Workshop</h3>

            <div class="form-group">
                <label>Materi Workshop</label>

                <input type="text"
                       name="materi"
                       value="{{ old('materi', $agenda['materi'] ?? '') }}">
            </div>

            <div class="form-group">
                <label>Pemateri</label>

                <input type="text"
                       name="pemateri"
                       value="{{ old('pemateri', $agenda['pemateri'] ?? '') }}">
            </div>

        </div>

        <div id="form-pameran" style="display: none;">

            <h3>Informasi Pameran Karya</h3>

            <div class="form-group">
                <label>Tema Pameran</label>

                <input type="text"
                       name="tema"
                       value="{{ old('tema', $agenda['tema'] ?? '') }}">
            </div>

            <div class="form-group">
                <label>Jumlah Karya</label>

                <input type="number"
                       name="jumlah_karya"
                       min="1"
                       value="{{ old('jumlah_karya', $agenda['jumlah_karya'] ?? '') }}">
            </div>

        </div>

        <div id="form-kepanitiaan" style="display: none;">

            <h3>Informasi Kepanitiaan</h3>

            <div class="form-group">
                <label>Divisi</label>

                <input type="text"
                       name="divisi"
                       value="{{ old('divisi', $agenda['divisi'] ?? '') }}">
            </div>

            <div class="form-group">
                <label>Pembahasan</label>

                <textarea name="pembahasan">{{ old('pembahasan', $agenda['pembahasan'] ?? '') }}</textarea>
            </div>

        </div>

        <h3>Status Agenda</h3>

        <div class="form-group">
            <label>Status</label>

            <select name="status" id="status" required>

                <option value="Direncanakan"
                    {{ old('status', $agenda['status']) == 'Direncanakan' ? 'selected' : '' }}>
                    Direncanakan
                </option>

                <option value="Selesai"
                    {{ old('status', $agenda['status']) == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

                <option value="Dibatalkan"
                    {{ old('status', $agenda['status']) == 'Dibatalkan' ? 'selected' : '' }}>
                    Dibatalkan
                </option>

            </select>
        </div>

        <div id="form-pembatalan" style="display: none;">

            <div class="form-group">
                <label>Alasan Pembatalan</label>

                <textarea name="alasan_pembatalan"
                          placeholder="Masukkan alasan pembatalan">{{ old('alasan_pembatalan', $agenda['alasan_pembatalan'] ?? '') }}</textarea>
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
    const jenisAgenda = document.getElementById('jenis_agenda');
    const statusAgenda = document.getElementById('status');

    function tampilkanForm() {

        document.getElementById('form-workshop').style.display = 'none';
        document.getElementById('form-pameran').style.display = 'none';
        document.getElementById('form-kepanitiaan').style.display = 'none';

        if (jenisAgenda.value === 'Workshop') {
            document.getElementById('form-workshop').style.display = 'block';
        }

        if (jenisAgenda.value === 'Pameran Karya') {
            document.getElementById('form-pameran').style.display = 'block';
        }

        if (jenisAgenda.value === 'Kepanitiaan') {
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
</script>

@endsection
