<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('impact_stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained('umkm')->cascadeOnDelete();
            $table->foreignId('konveksi_id')->nullable()->constrained('konveksi')->nullOnDelete();
            $table->string('judul');
            $table->text('cerita');
            $table->string('foto')->nullable();
            $table->enum('status_publikasi', ['menunggu', 'tampil', 'ditolak'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impact_stories');
    }
};
