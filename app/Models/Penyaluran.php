<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyaluran extends Model
{
    protected $table = 'penyaluran';

    protected $fillable = [
        'pengajuan_id', 'konveksi_id', 'umkm_id', 'kain_id',
        'berat_kg', 'tanggal_penyaluran', 'catatan', 'status',
    ];

    protected $casts = [
        'tanggal_penyaluran' => 'date',
    ];

    /**
     * Kode tampilan singkat, contoh: PN-00031.
     */
    public function getKodeAttribute(): string
    {
        return 'PN-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'selesai' ? 'Selesai' : 'Menunggu Pengambilan';
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function konveksi()
    {
        return $this->belongsTo(Konveksi::class);
    }

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }

    public function kain()
    {
        return $this->belongsTo(Kain::class);
    }
}
