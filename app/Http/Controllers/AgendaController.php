<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\JenisAgenda;
use App\Http\Requests\StoreAgendaRequest;
use App\Http\Requests\UpdateAgendaRequest;

class AgendaController extends Controller
{
    // Menampilkan halaman beranda
    public function home()
    {
        $agendas = Agenda::with('jenisAgenda')
            ->orderBy('id_agenda', 'asc')
            ->get();

        return view('agenda.beranda', compact('agendas'));
    }

    // Menampilkan seluruh agenda dengan pencarian,
    // filter jenis agenda, dan pagination
    public function index()
    {
        $query = Agenda::with('jenisAgenda');

        // Pencarian berdasarkan kode, nama kegiatan, atau lokasi
        $query->when(request('search'), function ($query, $search) {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('id_agenda', 'like', "%{$search}%")
                    ->orWhere('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        });

        // Filter berdasarkan jenis agenda
        $query->when(request('jenis_agenda_id'), function ($query, $jenisId) {
            $query->where('jenis_agenda_id', $jenisId);
        });

        $agendas = $query
            ->orderBy('id_agenda', 'asc')
            ->paginate(10)
            ->withQueryString();

        $jenisAgendas = JenisAgenda::orderBy('nama_jenis')->get();

        return view('agenda.index', compact('agendas', 'jenisAgendas'));
    }

    // Menampilkan form tambah agenda
    public function create()
    {
        $jenisAgendas = JenisAgenda::orderBy('nama_jenis')->get();

        return view('agenda.create', compact('jenisAgendas'));
    }

    // Menyimpan agenda baru menggunakan Form Request
    public function store(StoreAgendaRequest $request)
    {
        $validated = $request->validated();

        $jenisAgenda = JenisAgenda::findOrFail(
            $validated['jenis_agenda_id']
        );

        // Menyimpan nama jenis agenda untuk kompatibilitas data lama
        $validated['jenis_agenda'] = $jenisAgenda->nama_jenis;

        $validated['status'] = 'Direncanakan';
        $validated['alasan_pembatalan'] = '';

        Agenda::create($validated);

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    // Menampilkan detail agenda
    public function show(string $kode)
    {
        $agenda = Agenda::with('jenisAgenda')->findOrFail($kode);

        return view('agenda.show', compact('agenda'));
    }

    // Menampilkan form edit agenda
    public function edit(string $kode)
    {
        $agenda = Agenda::with('jenisAgenda')->findOrFail($kode);

        $jenisAgendas = JenisAgenda::orderBy('nama_jenis')->get();

        return view('agenda.edit', compact('agenda', 'jenisAgendas'));
    }

    // Memperbarui agenda menggunakan Form Request
    public function update(UpdateAgendaRequest $request, string $kode)
    {
        $agenda = Agenda::findOrFail($kode);

        $validated = $request->validated();

        $jenisAgenda = JenisAgenda::findOrFail(
            $validated['jenis_agenda_id']
        );

        // Alasan pembatalan dikosongkan jika status bukan Dibatalkan
        if ($validated['status'] !== 'Dibatalkan') {
            $validated['alasan_pembatalan'] = '';
        }

        // Menyimpan nama jenis agenda untuk kompatibilitas data lama
        $validated['jenis_agenda'] = $jenisAgenda->nama_jenis;

        $agenda->update($validated);

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    // Menghapus agenda
    public function destroy(string $kode)
    {
        $agenda = Agenda::findOrFail($kode);

        $agenda->delete();

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }
}
