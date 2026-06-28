<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konveksi;
use App\Models\Penyaluran;
use App\Models\Umkm;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulanan = Penyaluran::selectRaw("DATE_FORMAT(tanggal_penyaluran, '%Y-%m') as bulan, COUNT(*) as jumlah_transaksi, SUM(berat_kg) as total")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $laporan = [
            'total_konveksi'   => Konveksi::count(),
            'total_umkm'       => Umkm::count(),
            'total_kain_kg'    => Penyaluran::sum('berat_kg'),
            'total_penyaluran' => Penyaluran::count(),
            'periode'          => Carbon::now()->translatedFormat('F Y'),
        ];

        $topKonveksi = Konveksi::orderByDesc('impact_score')->take(5)->get();

        // Detail transaksi per penyaluran (baru)
        $penyaluranDetail = Penyaluran::with(['konveksi', 'umkm', 'kain'])
            ->latest()
            ->paginate(20);

        return view('admin.laporan', compact(
            'laporan', 'bulanan', 'topKonveksi', 'penyaluranDetail'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $bulanan = Penyaluran::selectRaw("DATE_FORMAT(tanggal_penyaluran, '%Y-%m') as bulan, COUNT(*) as jumlah_transaksi, SUM(berat_kg) as total")
            ->groupBy('bulan')->orderBy('bulan')->get();

        $laporan = [
            'total_konveksi'   => Konveksi::count(),
            'total_umkm'       => Umkm::count(),
            'total_kain_kg'    => Penyaluran::sum('berat_kg'),
            'total_penyaluran' => Penyaluran::count(),
            'periode'          => Carbon::now()->translatedFormat('F Y'),
        ];

        $topKonveksi     = Konveksi::orderByDesc('impact_score')->take(5)->get();
        $penyaluranDetail = Penyaluran::with(['konveksi', 'umkm', 'kain'])->latest()->get();

        $filename = 'laporan-rekain-'.Carbon::now()->format('Y-m-d').'.csv';
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($laporan, $bulanan, $topKonveksi, $penyaluranDetail) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['Laporan Ekosistem ReKain']);
            fputcsv($handle, ['Periode', $laporan['periode']]);
            fputcsv($handle, []);

            fputcsv($handle, ['Ringkasan']);
            fputcsv($handle, ['Total Konveksi', $laporan['total_konveksi']]);
            fputcsv($handle, ['Total UMKM', $laporan['total_umkm']]);
            fputcsv($handle, ['Total Kain Tersalurkan (Kg)', $laporan['total_kain_kg']]);
            fputcsv($handle, ['Total Penyaluran', $laporan['total_penyaluran']]);
            fputcsv($handle, []);

            fputcsv($handle, ['Tren Penyaluran per Bulan']);
            fputcsv($handle, ['Bulan', 'Jumlah Transaksi', 'Total (Kg)']);
            foreach ($bulanan as $b) {
                fputcsv($handle, [$b->bulan, $b->jumlah_transaksi, $b->total]);
            }
            fputcsv($handle, []);

            fputcsv($handle, ['Top 5 Konveksi (ReKain Impact Score)']);
            fputcsv($handle, ['Peringkat', 'Nama Perusahaan', 'Kota', 'Impact Score']);
            foreach ($topKonveksi as $i => $k) {
                fputcsv($handle, [$i + 1, $k->nama_perusahaan, $k->kota, $k->impact_score]);
            }
            fputcsv($handle, []);

            fputcsv($handle, ['Detail Transaksi Penyaluran']);
            fputcsv($handle, ['Kode', 'Tanggal', 'Konveksi', 'UMKM', 'Jenis Kain', 'Berat (Kg)', 'Status']);
            foreach ($penyaluranDetail as $p) {
                fputcsv($handle, [
                    $p->kode_penyaluran,
                    optional($p->created_at)->format('d/m/Y'),
                    $p->konveksi->nama_perusahaan ?? '-',
                    $p->umkm->nama_umkm ?? '-',
                    $p->kain->nama_kain ?? '-',
                    number_format($p->jumlah_kg ?? $p->berat_kg, 1),
                    $p->status,
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }
}
