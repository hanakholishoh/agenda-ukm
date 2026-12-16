<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisAgenda extends Model
{
    protected $table = 'jenis_agendas';

    protected $fillable = [
        'nama_jenis',
        'deskripsi',
    ];

    // Relasi: satu jenis agenda memiliki banyak agenda
    public function agendas(): HasMany
    {
        return $this->hasMany(Agenda::class, 'jenis_agenda_id');
    }
}
