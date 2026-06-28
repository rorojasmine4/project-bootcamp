<?php

namespace App\Http\Controllers\Konveksi;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\Penyaluran;
use App\Services\BadgeService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $konveksi = $request->user()->konveksi;

        $pengajuan = Pengajuan::whereHas('kain', fn ($q) => $q->where('konveksi_id', $konveksi->id))
            ->with(['umkm', 'kain'])
            ->latest()
            ->paginate(10);

        return view('konveksi.pengajuan.index', compact('konveksi', 'pengajuan'));
    }

    public function approve(Request $request, Pengajuan $pengajuan)
    {
        $this->authorizeOwnership($request, $pengajuan);

        abort_if($pengajuan->status !== 'menunggu', 422, 'Pengajuan ini sudah diproses sebelumnya.');

        DB::transaction(function () use ($pengajuan) {
            $kain = $pengajuan->kain()->lockForUpdate()->first();
            $konveksi = $kain->konveksi()->lockForUpdate()->first();

            $pengajuan->update(['status' => 'disetujui']);

            // Kurangi stok kain sebesar jumlah yang disetujui. Jika sisa
            // habis, tandai tersalurkan; jika masih ada sisa, kembalikan
            // ke "tersedia" supaya UMKM lain masih bisa mengajukan.
            $sisa = max($kain->berat_kg - $pengajuan->jumlah_kg, 0);
            $kain->update([
                'berat_kg' => $sisa,
                'status'   => $sisa > 0 ? 'tersedia' : 'tersalurkan',
            ]);

            $penyaluran = Penyaluran::create([
                'pengajuan_id'       => $pengajuan->id,
                'konveksi_id'        => $konveksi->id,
                'umkm_id'            => $pengajuan->umkm_id,
                'kain_id'            => $pengajuan->kain_id,
                'berat_kg'           => $pengajuan->jumlah_kg,
                'tanggal_penyaluran' => now(),
                'status'             => 'menunggu_pengambilan',
            ]);

            // Tambah impact score sederhana: 10 poin per Kg tersalurkan.
            $konveksi->increment('impact_score', (int) round($pengajuan->jumlah_kg * 10));
            $konveksi->refresh();

            NotificationService::send(
                $pengajuan->umkm->user ?? null,
                'Pengajuan disetujui',
                "Pengajuan {$pengajuan->jumlah_kg} Kg {$kain->nama_kain} telah disetujui dan sedang disalurkan oleh {$konveksi->nama_perusahaan}."
            );

            BadgeService::checkAndAward($konveksi);
        });

        return back()->with('status', 'Pengajuan disetujui dan kain telah disalurkan.');
    }

    public function reject(Request $request, Pengajuan $pengajuan)
    {
        $this->authorizeOwnership($request, $pengajuan);

        abort_if($pengajuan->status !== 'menunggu', 422, 'Pengajuan ini sudah diproses sebelumnya.');

        DB::transaction(function () use ($pengajuan) {
            $pengajuan->update(['status' => 'ditolak']);

            // Kembalikan status kain ke "tersedia" karena pengajuan batal.
            $pengajuan->kain()->update(['status' => 'tersedia']);

            NotificationService::send(
                $pengajuan->umkm->user ?? null,
                'Pengajuan ditolak',
                "Mohon maaf, pengajuan {$pengajuan->jumlah_kg} Kg {$pengajuan->kain->nama_kain} tidak dapat diproses oleh konveksi saat ini."
            );
        });

        return back()->with('status', 'Pengajuan ditolak.');
    }

    protected function authorizeOwnership(Request $request, Pengajuan $pengajuan): void
    {
        abort_unless($pengajuan->kain->konveksi_id === $request->user()->konveksi->id, 403);
    }
}
