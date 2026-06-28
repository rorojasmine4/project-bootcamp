<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';

    protected $fillable = ['user_id', 'judul', 'pesan', 'dibaca'];

    protected $casts = ['dibaca' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
