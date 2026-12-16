<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_wali_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('guru')->nullOnDelete();
            $table->enum('sikap_spiritual', ['Sangat Baik', 'Baik', 'Cukup'])->default('Baik');
            $table->enum('sikap_sosial', ['Sangat Baik', 'Baik', 'Cukup'])->default('Baik');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['tahun_ajaran_id', 'siswa_id'], 'catatan_wali_periode_siswa_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_wali_kelas');
    }
};
