<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kain;
use App\Models\KategoriKain;
use App\Models\Konveksi;
use App\Models\Umkm;
use App\Models\Pengajuan;
use App\Models\Penyaluran;
use App\Models\ImpactStory;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Persentase perubahan antara dua angka, dibatasi format yang aman
     * untuk ditampilkan (mengembalikan null jika baseline-nya nol agar
     * blade bisa menampilkan "-" daripada angka tak terhingga).
     */
    protected function pctChange(float $current, float $previous): ?float
    {
        if ($previous <= 0) {
            return $current > 0 ? 100.0 : null;
        }

        return round((($current - $previous) / $previous) * 100);
    }

    public function index(Request $request)
    {
        $periode = Carbon::now()->translatedFormat('F Y');

        $bulanIni = Carbon::now()->startOfMonth();
        $bulanLaluAwal = Carbon::now()->subMonth()->startOfMonth();
        $bulanLaluAkhir = Carbon::now()->subMonth()->endOfMonth();

        // ----- KPI utama + tren bulan ini vs bulan lalu -----
        // "Limbah Masuk" = total bobot kain yang pernah tercatat (stok saat
        // ini + yang sudah tersalurkan) — proxy karena stok kain berkurang
        // setelah disetujui sebagian, bukan dihapus.
        $totalMasukKg = Kain::sum('berat_kg') + Penyaluran::sum('berat_kg');
        $masukBulanIni = Kain::where('created_at', '>=', $bulanIni)->sum('berat_kg')
            + Penyaluran::where('tanggal_penyaluran', '>=', $bulanIni)->sum('berat_kg');
        $masukBulanLalu = Kain::whereBetween('created_at', [$bulanLaluAwal, $bulanLaluAkhir])->sum('berat_kg')
            + Penyaluran::whereBetween('tanggal_penyaluran', [$bulanLaluAwal, $bulanLaluAkhir])->sum('berat_kg');

        $totalDisalurkanKg = Penyaluran::sum('berat_kg');
        $disalurkanBulanIni = Penyaluran::where('tanggal_penyaluran', '>=', $bulanIni)->sum('berat_kg');
        $disalurkanBulanLalu = Penyaluran::whereBetween('tanggal_penyaluran', [$bulanLaluAwal, $bulanLaluAkhir])->sum('berat_kg');

        $dalamProsesKg = Pengajuan::where('status', 'menunggu')->sum('jumlah_kg');
        $dalamProsesBulanIni = Pengajuan::where('status', 'menunggu')->where('created_at', '>=', $bulanIni)->sum('jumlah_kg');
        $dalamProsesBulanLalu = Pengajuan::where('status', 'menunggu')->whereBetween('created_at', [$bulanLaluAwal, $bulanLaluAkhir])->sum('jumlah_kg');

        $konveksiAktif = Konveksi::where('status_verifikasi', 'terverifikasi')->count();
        $konveksiBaruBulanIni = Konveksi::where('created_at', '>=', $bulanIni)->count();

        $umkmTerdaftar = Umkm::count();
        $umkmBaruBulanIni = Umkm::where('created_at', '>=', $bulanIni)->count();

        $kpi = [
            'total_masuk_kg'      => $totalMasukKg,
            'tren_masuk'          => $this->pctChange($masukBulanIni, $masukBulanLalu),
            'total_disalurkan_kg' => $totalDisalurkanKg,
            'tren_disalurkan'     => $this->pctChange($disalurkanBulanIni, $disalurkanBulanLalu),
            'dalam_proses_kg'     => $dalamProsesKg,
            'tren_dalam_proses'   => $this->pctChange($dalamProsesBulanIni, $dalamProsesBulanLalu),
            'konveksi_aktif'      => $konveksiAktif,
            'konveksi_baru'       => $konveksiBaruBulanIni,
            'umkm_terdaftar'      => $umkmTerdaftar,
            'umkm_baru'           => $umkmBaruBulanIni,
        ];

        // ----- Grafik: limbah masuk vs disalurkan per bulan (6 bulan terakhir) -----
        $bulanLabels = collect(range(5, 0))->map(fn ($i) => Carbon::now()->subMonths($i));

        $masukPerBulan = Kain::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, SUM(berat_kg) as total")
            ->where('created_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('ym')->pluck('total', 'ym');

        $disalurkanPerBulan = Penyaluran::selectRaw("DATE_FORMAT(tanggal_penyaluran, '%Y-%m') as ym, SUM(berat_kg) as total")
            ->where('tanggal_penyaluran', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('ym')->pluck('total', 'ym');

        $grafik = [
            'masuk' => [
                'labels' => $bulanLabels->map(fn ($b) => $b->translatedFormat('M'))->toArray(),
                'data'   => $bulanLabels->map(fn ($b) => (float) ($masukPerBulan[$b->format('Y-m')] ?? 0))->toArray(),
            ],
            'disalurkan' => [
                'labels' => $bulanLabels->map(fn ($b) => $b->translatedFormat('M'))->toArray(),
                'data'   => $bulanLabels->map(fn ($b) => (float) ($disalurkanPerBulan[$b->format('Y-m')] ?? 0))->toArray(),
            ],
        ];

        // ----- Donut: distribusi kategori kain (berdasarkan total berat tercatat) -----
        $kategoriList = KategoriKain::with('kain')->get()->map(function ($kategori) {
            $stokSaatIni = $kategori->kain->sum('berat_kg');
            $sudahDisalurkan = Penyaluran::whereIn('kain_id', $kategori->kain->pluck('id'))->sum('berat_kg');

            return [
                'nama'  => $kategori->nama_kategori,
                'total' => $stokSaatIni + $sudahDisalurkan,
            ];
        })->sortByDesc('total')->values();

        $totalSemuaKategori = $kategoriList->sum('total') ?: 1;
        $kategoriTop = $kategoriList->take(3);
        $persenTop = $kategoriTop->map(fn ($k) => round($k['total'] / $totalSemuaKategori * 100));
        $sisaPersen = max(100 - $persenTop->sum(), 0);

        $kategoriKain = [
            'labels' => $kategoriTop->pluck('nama')->push('Lainnya')->toArray(),
            'data'   => $persenTop->push($sisaPersen)->toArray(),
        ];

        // ----- Tabel: penyaluran terbaru -----
        $penyaluranTerbaru = Penyaluran::with(['konveksi', 'umkm', 'kain'])
            ->latest('tanggal_penyaluran')
            ->take(6)
            ->get();

        $aktivitas = collect()
            ->concat(Penyaluran::with(['konveksi', 'umkm'])->latest('tanggal_penyaluran')->take(3)->get()
                ->map(fn ($p) => [
                    'tanggal' => optional($p->tanggal_penyaluran)->translatedFormat('d F Y'),
                    'sort'    => $p->tanggal_penyaluran,
                    'teks'    => "{$p->konveksi->nama_perusahaan} menyalurkan {$p->berat_kg} Kg ke {$p->umkm->nama_umkm}",
                ]))
            ->concat(ImpactStory::with('umkm')->latest()->take(3)->get()
                ->map(fn ($s) => [
                    'tanggal' => $s->created_at->translatedFormat('d F Y'),
                    'sort'    => $s->created_at,
                    'teks'    => "{$s->umkm->nama_umkm} mengunggah cerita dampak: \"{$s->judul}\"",
                ]))
            ->sortByDesc('sort')
            ->take(5)
            ->values();

        return view('admin.dashboard', compact('periode', 'kpi', 'grafik', 'kategoriKain', 'penyaluranTerbaru', 'aktivitas'));
    }
}
