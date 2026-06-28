<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konveksi;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class KonveksiController extends Controller
{
    public function index(Request $request)
    {
        $konveksi = Konveksi::with('user')
            ->when($request->filled('cari'), fn ($q) => $q->where('nama_perusahaan', 'like', '%'.$request->cari.'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status_verifikasi', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.konveksi.index', compact('konveksi'));
    }

    public function verify(Konveksi $konveksi)
    {
        $konveksi->update(['status_verifikasi' => 'terverifikasi']);

        NotificationService::send(
            $konveksi->user,
            'Akun terverifikasi',
            'Selamat! Akun konveksi '.$konveksi->nama_perusahaan.' telah diverifikasi oleh admin. Anda sekarang dapat mengunggah kain ke katalog.'
        );

        return back()->with('status', $konveksi->nama_perusahaan.' berhasil diverifikasi.');
    }

    public function reject(Konveksi $konveksi)
    {
        $konveksi->update(['status_verifikasi' => 'ditolak']);

        NotificationService::send(
            $konveksi->user,
            'Verifikasi akun ditolak',
            'Mohon maaf, pendaftaran konveksi '.$konveksi->nama_perusahaan.' belum dapat kami verifikasi. Silakan hubungi admin untuk informasi lebih lanjut.'
        );

        return back()->with('status', $konveksi->nama_perusahaan.' ditolak.');
    }
}
