<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm_favorit_kain', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('umkm_id');
            $table->unsignedBigInteger('kain_id');
            $table->timestamps();

            $table->unique(['umkm_id', 'kain_id']);

            // Nama tabel asli: 'umkm' dan 'kain' (bukan pluralized)
            $table->foreign('umkm_id')->references('id')->on('umkm')->onDelete('cascade');
            $table->foreign('kain_id')->references('id')->on('kain')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm_favorit_kain');
    }
};
