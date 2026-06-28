<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $table = 'umkm';

    protected $fillable = [
        'user_id', 'nama_umkm', 'kategori_usaha', 'kota', 'alamat',
        'logo', 'deskripsi', 'status_verifikasi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }

    public function penyaluran()
    {
        return $this->hasMany(Penyaluran::class);
    }

    public function impactStories()
    {
        return $this->hasMany(ImpactStory::class);
    }

    public function impactScores()
    {
        return $this->hasMany(ImpactScore::class);
    }

    /**
     * Kain yang difavoritkan UMKM ini.
     * Pivot table: umkm_favorit_kain (umkm_id, kain_id)
     */
    public function favoritKain()
    {
        return $this->belongsToMany(
            Kain::class,
            'umkm_favorit_kain',
            'umkm_id',
            'kain_id'
        )->withTimestamps();
    }
}
