<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Konveksi;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    public function index(Request $request)
    {
        $umkm = $request->user()->umkm;

        $mitra = Konveksi::where('status_verifikasi', 'terverifikasi')
            ->withCount(['penyaluran as total_ke_saya' => fn ($q) => $q->where('umkm_id', $umkm->id)])
            ->orderByDesc('impact_score')
            ->paginate(9);

        return view('umkm.mitra', compact('umkm', 'mitra'));
    }
}
