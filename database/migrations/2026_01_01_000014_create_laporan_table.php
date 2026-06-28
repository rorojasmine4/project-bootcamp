<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->string('periode'); // contoh: "2026-06"
            $table->unsignedInteger('total_konveksi')->default(0);
            $table->unsignedInteger('total_umkm')->default(0);
            $table->decimal('total_kain_kg', 10, 2)->default(0);
            $table->unsignedInteger('total_penyaluran')->default(0);
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
