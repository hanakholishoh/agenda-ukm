<?php

namespace App\Http\Requests;

use App\Models\JenisAgenda;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAgendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'nama_kegiatan' => 'required|string|max:255',
            'jenis_agenda_id' => 'required|exists:jenis_agendas,id',
            'tanggal' => 'required|date_format:Y-m-d',
            'lokasi' => 'required|string|max:255',

            'materi' => 'nullable|string',
            'pemateri' => 'nullable|string',
            'tema' => 'nullable|string',
            'jumlah_karya' => 'nullable|integer|min:1',
            'divisi' => 'nullable|string',
            'pembahasan' => 'nullable|string',

            'status' => 'required|in:Direncanakan,Selesai,Dibatalkan',
            'alasan_pembatalan' => 'nullable|string',
        ];

        $jenisAgenda = JenisAgenda::find(
            $this->input('jenis_agenda_id')
        );

        if ($jenisAgenda) {
            if ($jenisAgenda->nama_jenis === 'Workshop') {
                $rules['materi'] = 'required|string';
                $rules['pemateri'] = 'required|string';
            } elseif ($jenisAgenda->nama_jenis === 'Pameran Karya') {
                $rules['tema'] = 'required|string';
                $rules['jumlah_karya'] = 'required|integer|min:1';
            } elseif ($jenisAgenda->nama_jenis === 'Kepanitiaan') {
                $rules['divisi'] = 'required|string';
                $rules['pembahasan'] = 'required|string';
            }
        }

        if ($this->input('status') === 'Dibatalkan') {
            $rules['alasan_pembatalan'] = 'required|string';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'jenis_agenda_id.required' => 'Jenis agenda wajib dipilih.',
            'jenis_agenda_id.exists' => 'Jenis agenda tidak ditemukan.',
            'tanggal.required' => 'Tanggal kegiatan wajib diisi.',
            'tanggal.date_format' => 'Format tanggal harus YYYY-MM-DD.',
            'lokasi.required' => 'Lokasi kegiatan wajib diisi.',
            'materi.required' => 'Materi workshop wajib diisi.',
            'pemateri.required' => 'Nama pemateri wajib diisi.',
            'tema.required' => 'Tema pameran wajib diisi.',
            'jumlah_karya.required' => 'Jumlah karya wajib diisi.',
            'jumlah_karya.min' => 'Jumlah karya minimal 1.',
            'divisi.required' => 'Divisi wajib diisi.',
            'pembahasan.required' => 'Pembahasan wajib diisi.',
            'status.required' => 'Status agenda wajib dipilih.',
            'status.in' => 'Status agenda tidak valid.',
            'alasan_pembatalan.required' => 'Alasan pembatalan wajib diisi.',
        ];
    }
}
