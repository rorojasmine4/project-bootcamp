<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('impact_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konveksi_id')->nullable()->constrained('konveksi')->cascadeOnDelete();
            $table->foreignId('umkm_id')->nullable()->constrained('umkm')->cascadeOnDelete();
            $table->string('periode'); // contoh: "2026-06"
            $table->unsignedTinyInteger('sustainability_score')->default(0); // 0-100
            $table->unsignedInteger('impact_score')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impact_scores');
    }
};
