<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konveksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_perusahaan');
            $table->string('kota')->nullable();
            $table->text('alamat')->nullable();
            $table->string('logo')->nullable();
            $table->text('deskripsi')->nullable();
            $table->enum('status_verifikasi', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu');
            $table->unsignedTinyInteger('sustainability_score')->default(0); // 0-100
            $table->unsignedInteger('impact_score')->default(0);            // ReKain Impact Score
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konveksi');
    }
};
