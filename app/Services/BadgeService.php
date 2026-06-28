<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\Konveksi;
use App\Models\UserBadge;

class BadgeService
{
    /**
     * Cek skor konveksi terhadap syarat tiap badge, lalu berikan
     * badge baru yang syaratnya sudah terpenuhi (tidak menduplikasi).
     * Dipanggil otomatis setiap kali impact_score konveksi berubah
     * (mis. setelah penyaluran baru tercatat).
     */
    public static function checkAndAward(Konveksi $konveksi): array
    {
        if (! $konveksi->user_id) {
            return [];
        }

        $earned = Badge::where('syarat_minimal_impact_score', '<=', $konveksi->impact_score)
            ->whereDoesntHave('users', fn ($q) => $q->where('user_id', $konveksi->user_id))
            ->get();

        $awarded = [];

        foreach ($earned as $badge) {
            UserBadge::create([
                'user_id'           => $konveksi->user_id,
                'badge_id'          => $badge->id,
                'tanggal_diperoleh' => now()->toDateString(),
            ]);

            NotificationService::send(
                $konveksi->user,
                'Badge baru diraih! '.$badge->icon,
                "Selamat! Anda baru saja meraih badge \"{$badge->nama_badge}\" berkat kontribusi konsisten Anda."
            );

            $awarded[] = $badge;
        }

        return $awarded;
    }
}
