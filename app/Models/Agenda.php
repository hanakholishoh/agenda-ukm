<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Agenda extends Model
{
    protected $table = 'agendas';

    protected $primaryKey = 'id_agenda';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_agenda',
        'nama_kegiatan',
        'jenis_agenda',
        'jenis_agenda_id',
        'tanggal',
        'lokasi',
        'materi',
        'pemateri',
        'tema',
        'jumlah_karya',
        'divisi',
        'pembahasan',
        'status',
        'alasan_pembatalan',
    ];

    // Relasi: satu agenda dimiliki oleh satu jenis agenda
    public function jenisAgenda(): BelongsTo
    {
        return $this->belongsTo(JenisAgenda::class, 'jenis_agenda_id');
    }
}