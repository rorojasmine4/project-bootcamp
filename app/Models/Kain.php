<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kain extends Model
{
    protected $table = 'kain';

    protected $fillable = [
        'konveksi_id', 'kategori_kain_id', 'nama_kain', 'warna',
        'berat_kg', 'ukuran', 'foto', 'deskripsi', 'status',
    ];

    public function konveksi()
    {
        return $this->belongsTo(Konveksi::class);
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriKain::class, 'kategori_kain_id');
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }

    public function penyaluran()
    {
        return $this->hasMany(Penyaluran::class);
    }
}
