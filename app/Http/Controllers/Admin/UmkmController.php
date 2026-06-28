<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $umkm = Umkm::with('user')
            ->when($request->filled('cari'), fn ($q) => $q->where('nama_umkm', 'like', '%'.$request->cari.'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status_verifikasi', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.umkm.index', compact('umkm'));
    }

    public function verify(Umkm $umkm)
    {
        $umkm->update(['status_verifikasi' => 'terverifikasi']);

        NotificationService::send(
            $umkm->user,
            'Akun terverifikasi',
            'Selamat! Akun UMKM '.$umkm->nama_umkm.' telah diverifikasi oleh admin.'
        );

        return back()->with('status', $umkm->nama_umkm.' berhasil diverifikasi.');
    }

    public function reject(Umkm $umkm)
    {
        $umkm->update(['status_verifikasi' => 'ditolak']);

        NotificationService::send(
            $umkm->user,
            'Verifikasi akun ditolak',
            'Mohon maaf, pendaftaran UMKM '.$umkm->nama_umkm.' belum dapat kami verifikasi. Silakan hubungi admin untuk informasi lebih lanjut.'
        );

        return back()->with('status', $umkm->nama_umkm.' ditolak.');
    }
}
