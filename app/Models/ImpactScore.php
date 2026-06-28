<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImpactScore extends Model
{
    protected $table = 'impact_scores';

    protected $fillable = [
        'konveksi_id', 'umkm_id', 'periode', 'sustainability_score', 'impact_score',
    ];

    public function konveksi()
    {
        return $this->belongsTo(Konveksi::class);
    }

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }
}
