<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Kain;
use Illuminate\Http\Request;

class FavoritController extends Controller
{
    /**
     * Toggle favorit kain untuk UMKM yang sedang login.
     * Dipanggil via fetch() dari tombol hati di katalog.
     */
    public function toggle(Request $request, Kain $kain)
    {
        $umkm  = $request->user()->umkm;
        $aktif = $request->boolean('aktif');

        if ($aktif) {
            // Tambah ke favorit (jika belum ada)
            $umkm->favoritKain()->syncWithoutDetaching([$kain->id]);
        } else {
            // Hapus dari favorit
            $umkm->favoritKain()->detach($kain->id);
        }

        return response()->json([
            'ok'     => true,
            'aktif'  => $aktif,
            'kain_id' => $kain->id,
        ]);
    }
}
