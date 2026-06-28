<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ImpactStory;
use App\Models\Penyaluran;
use App\Models\Konveksi;
use App\Models\Umkm;
use App\Models\Kain;
use App\Models\PesanKontak;

class LandingController extends Controller
{
    protected function impactStats(): array
    {
        $totalKain       = Penyaluran::sum('berat_kg');
        $totalKategori   = \App\Models\KategoriKain::distinct('id')->count('id');
        $totalKonveksi   = Konveksi::where('status_verifikasi', 'terverifikasi')->count();
        $totalUmkm       = Umkm::where('status_verifikasi', 'terverifikasi')->count();
        $kainTerdaftar   = Kain::sum('berat_kg') + $totalKain;
        $utilisasi       = $kainTerdaftar > 0 ? round(($totalKain / $kainTerdaftar) * 100) : 0;
        $produkDihasilkan = ImpactStory::where('status_publikasi', 'tampil')->count();

        return [
            'total_kain_kg'     => $totalKain,
            'total_umkm'        => $totalUmkm,
            'total_konveksi'    => $totalKonveksi,
            'total_kategori'    => $totalKategori,
            'utilisasi_persen'  => min($utilisasi, 100),
            'produk_dihasilkan' => $produkDihasilkan,
        ];
    }

    protected function mapStory(ImpactStory $story): array
    {
        $gradients = [
            'linear-gradient(135deg,#D97757,#A5D6A7)',
            'linear-gradient(135deg,#2E7D32,#A5D6A7)',
            'linear-gradient(135deg,#D97757,#2E7D32)',
        ];
        return [
            'judul'    => $story->judul,
            'cerita'   => $story->cerita,
            'foto'     => $story->foto,
            'tag'      => '🧵 Produk Daur Ulang',
            'umkm'     => $story->umkm->nama_umkm ?? '-',
            'konveksi' => $story->konveksi->nama_perusahaan ?? '-',
            'gradient' => $gradients[$story->id % count($gradients)],
        ];
    }

    /**
     * Beranda: tambah mitra tersedia, galeri UMKM, peringkat konveksi
     */
    public function index(Request $request)
    {
        $impact = $this->impactStats();

        $stories = ImpactStory::with(['umkm', 'konveksi'])
            ->where('status_publikasi', 'tampil')
            ->latest()->take(3)->get()
            ->map(fn ($s) => $this->mapStory($s))->toArray();

        // Mitra tersedia: konveksi terverifikasi + jumlah kain tersedia
        $mitraTersedia = Konveksi::where('status_verifikasi', 'terverifikasi')
            ->withCount(['kain as kain_tersedia' => fn ($q) => $q->where('status', 'tersedia')])
            ->orderByDesc('kain_tersedia')
            ->take(8)
            ->get();

        // Peringkat konveksi kontribusi hijau
        $peringkatKonveksi = Konveksi::where('status_verifikasi', 'terverifikasi')
            ->withSum(['penyaluran as total_kain_kg'], 'berat_kg')
            ->orderByDesc('impact_score')
            ->take(5)
            ->get();

        // Galeri UMKM: story yang sudah tayang dan punya foto
        $galeriUmkm = ImpactStory::where('status_publikasi', 'tampil')
            ->whereNotNull('foto')
            ->with('umkm')
            ->latest()
            ->take(8)
            ->get();

        return view('landing.index', compact(
            'impact', 'stories', 'mitraTersedia', 'peringkatKonveksi', 'galeriUmkm'
        ));
    }

    /**
     * Tentang: gabungan Masalah + Solusi + Dampak jadi satu halaman ringkas
     */
    public function tentang(Request $request)
    {
        $impact      = $this->impactStats();
        $topKonveksi = Konveksi::orderByDesc('impact_score')->take(5)->get();

        return view('landing.tentang', compact('impact', 'topKonveksi'));
    }

    /**
     * Redirect lama: masalah/solusi/dampak → tentang
     */
    public function masalah()  { return redirect()->route('tentang'); }
    public function solusi()   { return redirect()->route('tentang'); }
    public function dampak()   { return redirect()->route('tentang'); }

    /**
     * Cerita Dampak
     */
    public function ceritaDampak(Request $request)
    {
        $stories = ImpactStory::with(['umkm', 'konveksi'])
            ->where('status_publikasi', 'tampil')
            ->latest()->paginate(9)->withQueryString();

        $stories->getCollection()->transform(
            fn ($s) => (object) (['id' => $s->id] + $this->mapStory($s))
        );

        return view('landing.cerita', compact('stories'));
    }

    public function kontak(Request $request)
    {
        return view('landing.kontak');
    }

    public function kirimPesan(Request $request)
    {
        $data = $request->validate([
            'nama'   => ['required', 'string', 'max:150'],
            'email'  => ['required', 'email', 'max:150'],
            'subjek' => ['nullable', 'string', 'max:150'],
            'pesan'  => ['required', 'string', 'max:2000'],
        ]);

        PesanKontak::create($data);

        return back()->with('status', 'Pesan Anda berhasil terkirim! Tim ReKain akan menghubungi Anda secepatnya.');
    }
}
