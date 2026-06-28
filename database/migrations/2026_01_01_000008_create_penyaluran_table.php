<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyaluran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
            $table->foreignId('konveksi_id')->constrained('konveksi');
            $table->foreignId('umkm_id')->constrained('umkm');
            $table->foreignId('kain_id')->constrained('kain');
            $table->decimal('berat_kg', 8, 2);
            $table->date('tanggal_penyaluran');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyaluran');
    }
};
