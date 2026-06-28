<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kain;
use App\Models\KategoriKain;
use Illuminate\Http\Request;

class KainController extends Controller
{
    /**
     * "Data Limbah" — pantauan admin atas seluruh sisa kain dari semua
     * konveksi (read-only; aksi unggah/edit/hapus tetap milik konveksi
     * pemilik masing-masing kain).
     */
    public function index(Request $request)
    {
        $kain = Kain::with(['konveksi', 'kategori'])
            ->when($request->filled('cari'), fn ($q) => $q->where('nama_kain', 'like', '%'.$request->cari.'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('kategori_kain_id'), fn ($q) => $q->where('kategori_kain_id', $request->kategori_kain_id))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $kategori = KategoriKain::orderBy('nama_kategori')->get();

        $ringkasan = [
            'total'        => Kain::count(),
            'tersedia'     => Kain::where('status', 'tersedia')->count(),
            'diajukan'     => Kain::where('status', 'diajukan')->count(),
            'tersalurkan'  => Kain::where('status', 'tersalurkan')->count(),
        ];

        return view('admin.kain.index', compact('kain', 'kategori', 'ringkasan'));
    }
}
