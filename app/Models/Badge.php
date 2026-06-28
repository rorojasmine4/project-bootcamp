<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected $table = 'badges';

    protected $fillable = ['nama_badge', 'icon', 'deskripsi', 'syarat_minimal_impact_score'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_badges')->withPivot('tanggal_diperoleh');
    }
}
