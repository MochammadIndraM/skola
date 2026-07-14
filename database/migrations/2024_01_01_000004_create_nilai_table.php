<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->enum('jenis', ['UTS', 'UAS']);
            $table->enum('semester', ['1', '2']);
            $table->string('tahun_ajaran', 9);
            $table->decimal('nilai', 5, 2);
            $table->timestamps();

            $table->unique(['siswa_id', 'mapel_id', 'jenis', 'semester', 'tahun_ajaran'], 'nilai_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
