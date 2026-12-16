
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agendas', function (Blueprint $table) {
            $table->string('id_agenda', 20)->primary();
            $table->string('nama_kegiatan');
            $table->string('jenis_agenda');
            $table->date('tanggal');
            $table->string('lokasi');

            // Informasi tambahan kegiatan
            $table->text('materi')->nullable();
            $table->string('pemateri')->nullable();
            $table->string('tema')->nullable();
            $table->integer('jumlah_karya')->nullable();
            $table->string('divisi')->nullable();
            $table->text('pembahasan')->nullable();

            // Status kegiatan
            $table->string('status')->default('Direncanakan');
            $table->text('alasan_pembatalan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};

