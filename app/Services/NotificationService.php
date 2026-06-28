<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    /**
     * Kirim notifikasi ke satu user.
     */
    public static function send(?User $user, string $judul, string $pesan): ?Notification
    {
        if (! $user) {
            return null;
        }

        return Notification::create([
            'user_id' => $user->id,
            'judul'   => $judul,
            'pesan'   => $pesan,
            'dibaca'  => false,
        ]);
    }
}
