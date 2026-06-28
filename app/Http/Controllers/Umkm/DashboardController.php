<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Umkm;
use App\Models\Kain;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /** @var Umkm $umkm */
        $umkm = $request->user()->umkm;

        $kpi = [
            'total_kain_kg'       => $umkm->penyaluran()->sum('berat_kg'),
            'mitra_konveksi'      => $umkm->penyaluran()->distinct('konveksi_id')->count('konveksi_id'),
            'pengajuan_aktif'     => $umkm->pengajuan()->where('status', 'menunggu')->count(),
            'produk_dihasilkan'   => $umkm->impactStories()->count(),
            'pengajuan_disetujui' => $umkm->pengajuan()->where('status', 'disetujui')->count(),
            // Progress bar bulan ini
            'kain_bulan_ini'      => $umkm->penyaluran()
                                        ->whereMonth('created_at', now()->month)
                                        ->whereYear('created_at', now()->year)
                                        ->sum('berat_kg'),
            'target_bulanan'      => 50,
        ];

        $katalog = Kain::where('status', 'tersedia')
            ->with('konveksi', 'kategori')
            ->latest()
            ->take(4)
            ->get()
            ->map(fn ($k) => [
                'id'        => $k->id,
                'nama_kain' => $k->nama_kain,
                'konveksi'  => $k->konveksi->nama_perusahaan ?? '-',
                'kota'      => $k->konveksi->kota ?? '',
                'jenis'     => $k->kategori->nama_kategori ?? 'Kain',
                'berat_kg'  => $k->berat_kg,
                'ukuran'    => $k->ukuran,
                'foto'      => $k->foto,
                'gradient'  => 'linear-gradient(135deg,#D97757,#A5D6A7)',
            ])->toArray();

        $statusPengajuan = $umkm->pengajuan()
            ->with('kain.konveksi')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($p) => [
                'tanggal' => $p->created_at->translatedFormat('d F Y'),
                'status'  => $p->status,
                'teks'    => "Pengajuan {$p->jumlah_kg} Kg {$p->kain->nama_kain} "
                    . ($p->status === 'disetujui' ? 'disetujui'
                    : ($p->status === 'ditolak'   ? 'ditolak'
                    : 'menunggu konfirmasi'))
                    . " — {$p->kain->konveksi->nama_perusahaan}",
            ])->toArray();

        $kategori = \App\Models\KategoriKain::orderBy('nama_kategori')->get();

        return view('umkm.dashboard', compact(
            'umkm', 'kpi', 'katalog', 'statusPengajuan', 'kategori'
        ));
    }
}
