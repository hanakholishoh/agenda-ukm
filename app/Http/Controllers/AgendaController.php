<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AgendaController extends Controller
{
    // Menampilkan halaman beranda
    public function home()
    {
        $agendas = session()->get('agendas', []);

        return view('agenda.beranda', compact('agendas'));
    }

    // Menampilkan seluruh agenda
    public function index()
    {
        $agendas = session()->get('agendas', []);

        return view('agenda.index', compact('agendas'));
    }

    // Menampilkan form tambah agenda
    public function create()
    {
        return view('agenda.create');
    }

    // Menyimpan agenda baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_agenda' => 'required|string|max:20',
            'nama_kegiatan' => 'required|string|max:255',
            'jenis_agenda' => 'required|in:Workshop,Pameran Karya,Kepanitiaan',
            'tanggal' => 'required|date_format:Y-m-d',
            'lokasi' => 'required|string|max:255',
            'materi' => 'nullable|string',
            'pemateri' => 'nullable|string',
            'tema' => 'nullable|string',
            'jumlah_karya' => 'nullable|integer|min:1',
            'divisi' => 'nullable|string',
            'pembahasan' => 'nullable|string',
        ]);

        // Validasi berdasarkan jenis agenda
        if ($validated['jenis_agenda'] === 'Workshop') {
            $request->validate([
                'materi' => 'required|string',
                'pemateri' => 'required|string',
            ]);
        } elseif ($validated['jenis_agenda'] === 'Pameran Karya') {
            $request->validate([
                'tema' => 'required|string',
                'jumlah_karya' => 'required|integer|min:1',
            ]);
        } elseif ($validated['jenis_agenda'] === 'Kepanitiaan') {
            $request->validate([
                'divisi' => 'required|string',
                'pembahasan' => 'required|string',
            ]);
        }

        $agendas = session()->get('agendas', []);

        // Memeriksa ID agenda duplikat
        if (isset($agendas[$validated['id_agenda']])) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_agenda' => 'ID agenda sudah digunakan.'
                ]);
        }

        $validated['status'] = 'Direncanakan';
        $validated['alasan_pembatalan'] = '';

        // Menyimpan agenda ke session
        $agendas[$validated['id_agenda']] = $validated;

        session()->put('agendas', $agendas);

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    // Menampilkan detail agenda
    public function show(string $kode)
    {
        $agendas = session()->get('agendas', []);

        if (!isset($agendas[$kode])) {
            return redirect()->route('agenda.index')
                ->with('error', 'Agenda tidak ditemukan.');
        }

        $agenda = $agendas[$kode];

        return view('agenda.show', compact('agenda'));
    }

    // Menampilkan form edit agenda
    public function edit(string $kode)
    {
        $agendas = session()->get('agendas', []);

        if (!isset($agendas[$kode])) {
            return redirect()->route('agenda.index')
                ->with('error', 'Agenda tidak ditemukan.');
        }

        $agenda = $agendas[$kode];

        return view('agenda.edit', compact('agenda'));
    }

    // Memperbarui agenda
    public function update(Request $request, string $kode)
    {
        $agendas = session()->get('agendas', []);

        if (!isset($agendas[$kode])) {
            return redirect()->route('agenda.index')
                ->with('error', 'Agenda tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'jenis_agenda' => 'required|in:Workshop,Pameran Karya,Kepanitiaan',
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
        ]);

        // Validasi berdasarkan jenis agenda
        if ($validated['jenis_agenda'] === 'Workshop') {
            $request->validate([
                'materi' => 'required|string',
                'pemateri' => 'required|string',
            ]);
        } elseif ($validated['jenis_agenda'] === 'Pameran Karya') {
            $request->validate([
                'tema' => 'required|string',
                'jumlah_karya' => 'required|integer|min:1',
            ]);
        } elseif ($validated['jenis_agenda'] === 'Kepanitiaan') {
            $request->validate([
                'divisi' => 'required|string',
                'pembahasan' => 'required|string',
            ]);
        }

        // Alasan pembatalan wajib jika status dibatalkan
        if ($validated['status'] === 'Dibatalkan') {
            $request->validate([
                'alasan_pembatalan' => 'required|string',
            ]);
        } else {
            $validated['alasan_pembatalan'] = '';
        }

        $validated['id_agenda'] = $kode;

        // Memperbarui data agenda
        $agendas[$kode] = $validated;

        session()->put('agendas', $agendas);

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    // Menghapus agenda
    public function destroy(string $kode)
    {
        $agendas = session()->get('agendas', []);

        if (!isset($agendas[$kode])) {
            return redirect()->route('agenda.index')
                ->with('error', 'Agenda tidak ditemukan.');
        }

        unset($agendas[$kode]);

        session()->put('agendas', $agendas);

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }
}
