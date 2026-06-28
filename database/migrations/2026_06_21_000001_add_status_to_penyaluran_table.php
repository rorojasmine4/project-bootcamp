<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan status pengambilan fisik pada baris penyaluran, agar
     * UMKM/konveksi/admin bisa melihat "Alur Penyaluran" (Diajukan UMKM →
     * Disetujui Konveksi → Menunggu Pengambilan → Selesai) di halaman
     * Detail Penyaluran. Dua status pertama disimpulkan dari timestamp
     * pengajuan & penyaluran yang sudah ada; kolom ini hanya menyimpan
     * dua status terakhir.
     */
    public function up(): void
    {
        Schema::table('penyaluran', function (Blueprint $table) {
            $table->enum('status', ['menunggu_pengambilan', 'selesai'])
                ->default('menunggu_pengambilan')
                ->after('catatan');
        });
    }

    public function down(): void
    {
        Schema::table('penyaluran', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
