<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('nama_badge'); // Green Partner, Eco Contributor, Sustainability Champion, dst
            $table->string('icon');       // emoji atau nama ikon, contoh: "🌱"
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('syarat_minimal_impact_score')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('badges');
    }
};
