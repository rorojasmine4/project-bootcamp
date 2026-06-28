<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Kain;
use App\Models\KategoriKain;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $umkm = $request->user()->umkm;

        // Jika filter favorit aktif, tampilkan hanya kain yang difavoritkan
        if ($request->boolean('favorit')) {
            $kain = $umkm->favoritKain()
                ->where('kain.status', 'tersedia')
                ->with(['konveksi', 'kategori'])
                ->when($request->filled('cari'), fn ($q) => $q->where('nama_kain', 'like', '%'.$request->cari.'%'))
                ->paginate(8)
                ->withQueryString();
        } else {
            $kain = Kain::where('status', 'tersedia')
                ->with(['konveksi', 'kategori'])
                ->when($request->filled('kategori_kain_id'), fn ($q) => $q->where('kategori_kain_id', $request->kategori_kain_id))
                ->when($request->filled('cari'), fn ($q) => $q->where('nama_kain', 'like', '%'.$request->cari.'%'))
                ->when($request->filled('kota'), fn ($q) => $q->whereHas('konveksi', fn ($qq) => $qq->where('kota', $request->kota)))
                ->when($request->jumlah === 'terbanyak', fn ($q) => $q->orderByDesc('berat_kg'))
                ->when($request->jumlah === 'tersedikit', fn ($q) => $q->orderBy('berat_kg'))
                ->when(!$request->filled('jumlah'), fn ($q) => $q->latest())
                ->paginate(8)
                ->withQueryString();
        }

        // Tandai kain mana yang difavoritkan user ini
        $favoritIds = $umkm->favoritKain()->pluck('kain.id')->toArray();
        $kain->getCollection()->transform(function ($k) use ($favoritIds) {
            $k->isFavorit = in_array($k->id, $favoritIds);
            return $k;
        });

        $favoritCount = $umkm->favoritKain()->count();
        $kategori     = KategoriKain::orderBy('nama_kategori')->get();
        $kotaList     = \App\Models\Konveksi::select('kota')->distinct()->orderBy('kota')->pluck('kota');

        return view('umkm.katalog', compact('umkm', 'kain', 'kategori', 'kotaList', 'favoritCount'));
    }
}
