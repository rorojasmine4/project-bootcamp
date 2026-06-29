<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatHistory extends Model
{
    protected $table = 'chat_histories';

    protected $fillable = ['umkm_id', 'role', 'content'];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }
}
