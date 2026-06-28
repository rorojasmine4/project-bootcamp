<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kain', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konveksi_id')->constrained('konveksi')->cascadeOnDelete();
            $table->foreignId('kategori_kain_id')->constrained('kategori_kain');
            $table->string('nama_kain');
            $table->string('warna')->nullable();
            $table->decimal('berat_kg', 8, 2);
            $table->string('ukuran')->nullable(); // contoh: "2x1.4 m" atau "Campuran"
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['tersedia', 'diajukan', 'tersalurkan'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kain');
    }
};
