<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKain extends Model
{
    protected $table = 'kategori_kain';

    protected $fillable = ['nama_kategori', 'deskripsi'];

    public function kain()
    {
        return $this->hasMany(Kain::class);
    }
}
