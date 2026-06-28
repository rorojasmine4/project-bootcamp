<?php

namespace App\Http\Controllers\Konveksi;

use App\Http\Controllers\Controller;
use App\Models\Penyaluran;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class PenyaluranController extends Controller
{
    public function index(Request $request)
    {
        $konveksi = $request->user()->konveksi;

        $penyaluran = $konveksi->penyaluran()
            ->with(['umkm', 'kain'])
            ->latest('tanggal_penyaluran')
            ->paginate(10);

        return view('konveksi.penyaluran.index', compact('konveksi', 'penyaluran'));
    }

    public function show(Request $request, Penyaluran $penyaluran)
    {
        $this->authorizeOwnership($request, $penyaluran);

        $penyaluran->load(['umkm', 'kain.konveksi', 'konveksi', 'pengajuan']);

        return view('konveksi.penyaluran.show', compact('penyaluran'));
    }

    /**
     * Tandai bahwa UMKM sudah benar-benar mengambil/menerima kain secara
     * fisik. Melengkapi langkah terakhir "Alur Penyaluran".
     */
    public function markSelesai(Request $request, Penyaluran $penyaluran)
    {
        $this->authorizeOwnership($request, $penyaluran);

        abort_if($penyaluran->status === 'selesai', 422, 'Penyaluran ini sudah ditandai selesai.');

        $penyaluran->update(['status' => 'selesai']);

        NotificationService::send(
            $penyaluran->umkm->user ?? null,
            'Kain sudah diambil',
            "Penyaluran {$penyaluran->kode} ({$penyaluran->berat_kg} Kg {$penyaluran->kain->nama_kain}) telah ditandai selesai oleh konveksi."
        );

        return back()->with('status', 'Penyaluran ditandai selesai. Terima kasih sudah memperbarui status!');
    }

    protected function authorizeOwnership(Request $request, Penyaluran $penyaluran): void
    {
        abort_unless($penyaluran->konveksi_id === $request->user()->konveksi->id, 403);
    }
}
