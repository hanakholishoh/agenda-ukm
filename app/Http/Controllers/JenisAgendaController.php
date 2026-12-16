<?php

namespace App\Http\Controllers;

use App\Models\JenisAgenda;
use Illuminate\Database\QueryException;

class JenisAgendaController extends Controller
{
    /**
     * Menghapus jenis agenda.
     */
    public function destroy(int $id)
    {
        $jenisAgenda = JenisAgenda::findOrFail($id);

        try {
            $jenisAgenda->delete();

            return redirect()->route('agenda.index')
                ->with('success', 'Jenis agenda berhasil dihapus.');

        } catch (QueryException $e) {

            // Mencatat kesalahan database ke log Laravel
            report($e);

            return redirect()->route('agenda.index')
                ->with(
                    'error',
                    'Jenis agenda tidak dapat dihapus karena masih digunakan oleh agenda.'
                );
        }
    }
}
