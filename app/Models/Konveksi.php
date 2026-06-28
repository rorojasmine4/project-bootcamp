<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konveksi extends Model
{
    protected $table = 'konveksi';

    protected $fillable = [
        'user_id', 'nama_perusahaan', 'kota', 'alamat', 'logo',
        'deskripsi', 'status_verifikasi', 'sustainability_score', 'impact_score',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kain()
    {
        return $this->hasMany(Kain::class);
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
}
