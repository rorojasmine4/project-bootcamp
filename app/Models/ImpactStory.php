<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImpactStory extends Model
{
    protected $table = 'impact_stories';

    protected $fillable = ['umkm_id', 'konveksi_id', 'judul', 'cerita', 'foto', 'status_publikasi'];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }

    public function konveksi()
    {
        return $this->belongsTo(Konveksi::class);
    }
}
