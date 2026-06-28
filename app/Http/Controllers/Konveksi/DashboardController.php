<?php

namespace App\Http\Controllers\Konveksi;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\Konveksi;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /** @var Konveksi $konveksi */
        $konveksi = $request->user()->konveksi;

        $kpi = [
            'kain_tersalurkan_kg'  => $konveksi->penyaluran()->sum('berat_kg'),
            'umkm_terbantu'        => $konveksi->penyaluran()->distinct('umkm_id')->count('umkm_id'),
            'sustainability_score' => $konveksi->sustainability_score ?? 0,
            'impact_score'         => $konveksi->impact_score ?? 0,
            'badge_utama'          => optional($konveksi->user?->badges()->orderByDesc('syarat_minimal_impact_score')->first())->nama_badge ?? 'Belum ada badge',
        ];

        $pengajuanBaru = Pengajuan::whereHas('kain', fn ($q) => $q->where('konveksi_id', $konveksi->id))
            ->where('status', 'menunggu')->count();

        // Leaderboard lintas konveksi berdasarkan ReKain Impact Score (data nyata).
        $leaderboard = Konveksi::orderByDesc('impact_score')
            ->take(3)
            ->get()
            ->map(fn ($k, $i) => [
                'medal'         => ['🥇', '🥈', '🥉'][$i] ?? ($i + 1),
                'nama'          => $k->nama_perusahaan,
                'impact_score'  => $k->impact_score,
                'umkm_terbantu' => $k->penyaluran()->distinct('umkm_id')->count('umkm_id'),
                'is_me'         => $k->id === $konveksi->id,
            ])->toArray();

        // Semua badge yang ada, ditandai earned jika konveksi sudah meraihnya.
        $earnedBadgeIds = $konveksi->user
            ? $konveksi->user->badges()->pluck('badges.id')->toArray()
            : [];

        $palette = ['var(--forest-tint)', 'var(--terracotta-tint)', '#FFF6DD', 'var(--paper-2)'];
        $badges = Badge::orderBy('syarat_minimal_impact_score')->get()
            ->map(fn ($b, $i) => [
                'icon'   => $b->icon,
                'nama'   => $b->nama_badge,
                'earned' => in_array($b->id, $earnedBadgeIds, true),
                'bg'     => $palette[$i % count($palette)],
            ])->toArray();

        $riwayat = $konveksi->penyaluran()
            ->with(['umkm', 'kain'])
            ->latest('tanggal_penyaluran')
            ->take(5)
            ->get()
            ->map(fn ($p) => [
                'tanggal'    => optional($p->tanggal_penyaluran)->translatedFormat('d F Y'),
                'berat_kg'   => $p->berat_kg,
                'jenis_kain' => $p->kain->nama_kain ?? 'Kain',
                'umkm'       => $p->umkm->nama_umkm ?? '-',
            ])->toArray();

        // Daftar limbah (sisa kain) terbaru milik konveksi ini, lengkap
        // dengan status terkini untuk ditampilkan sebagai badge di dashboard.
        $limbahTerbaru = $konveksi->kain()
            ->latest()
            ->take(5)
            ->get();

        return view('konveksi.dashboard', compact('konveksi', 'kpi', 'pengajuanBaru', 'leaderboard', 'badges', 'riwayat', 'limbahTerbaru'));
    }
}
