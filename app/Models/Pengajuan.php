<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';

    protected $fillable = ['umkm_id', 'kain_id', 'jumlah_kg', 'pesan', 'status'];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }

    public function kain()
    {
        return $this->belongsTo(Kain::class);
    }

    public function penyaluran()
    {
        return $this->hasOne(Penyaluran::class);
    }
}
