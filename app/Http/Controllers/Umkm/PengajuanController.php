<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Kain;
use App\Models\Pengajuan;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $umkm = $request->user()->umkm;

        $pengajuan = $umkm->pengajuan()
            ->with(['kain.konveksi'])
            ->latest()
            ->paginate(10);

        return view('umkm.pengajuan.index', compact('umkm', 'pengajuan'));
    }

    public function store(Request $request)
    {
        $umkm = $request->user()->umkm;

        $data = $request->validate([
            'kain_id'   => ['required', 'exists:kain,id'],
            'jumlah_kg' => ['required', 'numeric', 'min:0.1'],
            'pesan'     => ['nullable', 'string', 'max:500'],
        ]);

        $pengajuan = DB::transaction(function () use ($data, $umkm) {
            // Lock baris kain agar tidak terjadi over-allocation jika ada
            // dua UMKM mengajukan kain yang sama secara bersamaan.
            $kain = Kain::with('konveksi')->lockForUpdate()->findOrFail($data['kain_id']);

            abort_if($kain->status !== 'tersedia', 422, 'Kain ini sudah tidak tersedia.');
            abort_if(
                $kain->konveksi?->status_verifikasi !== 'terverifikasi',
                422,
                'Konveksi pemilik kain ini belum terverifikasi, pengajuan tidak dapat diproses.'
            );
            abort_if(
                $data['jumlah_kg'] > $kain->berat_kg,
                422,
                'Jumlah yang diajukan melebihi stok kain yang tersedia ('.$kain->berat_kg.' Kg).'
            );

            $pengajuan = Pengajuan::create([
                'umkm_id'   => $umkm->id,
                'kain_id'   => $kain->id,
                'jumlah_kg' => $data['jumlah_kg'],
                'pesan'     => $data['pesan'] ?? null,
                'status'    => 'menunggu',
            ]);

            // Tandai kain sebagai "diajukan" supaya tidak diajukan ganda
            // oleh UMKM lain selagi menunggu keputusan konveksi.
            $kain->update(['status' => 'diajukan']);

            NotificationService::send(
                $kain->konveksi?->user,
                'Pengajuan baru masuk',
                "{$umkm->nama_umkm} mengajukan {$data['jumlah_kg']} Kg {$kain->nama_kain}. Silakan tinjau di halaman Pengajuan Masuk."
            );

            return $pengajuan;
        });

        return back()->with('status', 'Pengajuan terkirim ke konveksi, mohon tunggu konfirmasi.');
    }
}
