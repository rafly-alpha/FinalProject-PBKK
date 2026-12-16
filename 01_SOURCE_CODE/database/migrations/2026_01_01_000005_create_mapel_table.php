<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mapel', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mapel', 20)->unique();
            $table->string('nama_mapel', 100);
            $table->enum('kategori', ['Wajib', 'Kejuruan', 'Muatan Lokal'])->default('Wajib');
            $table->unsignedTinyInteger('kkm')->default(75);
            $table->foreignId('guru_id')->nullable()->constrained('guru')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mapel');
    }
};
