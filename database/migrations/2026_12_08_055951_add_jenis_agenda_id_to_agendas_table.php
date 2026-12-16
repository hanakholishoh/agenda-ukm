<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->foreignId('jenis_agenda_id')
                ->nullable()
                ->after('jenis_agenda')
                ->constrained('jenis_agendas')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->dropForeign(['jenis_agenda_id']);
            $table->dropColumn('jenis_agenda_id');
        });
    }
};