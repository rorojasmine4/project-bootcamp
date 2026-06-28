<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyaluran;
use Illuminate\Http\Request;

class PenyaluranController extends Controller
{
    public function index(Request $request)
    {
        $penyaluran = Penyaluran::with(['konveksi', 'umkm', 'kain'])
            ->latest('tanggal_penyaluran')
            ->paginate(12);

        return view('admin.penyaluran.index', compact('penyaluran'));
    }

    public function show(Penyaluran $penyaluran)
    {
        $penyaluran->load(['umkm', 'kain.konveksi', 'konveksi', 'pengajuan']);

        return view('admin.penyaluran.show', compact('penyaluran'));
    }
}
