<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PesanKontak;
use Illuminate\Http\Request;

class PesanKontakController extends Controller
{
    public function index(Request $request)
    {
        $pesan = PesanKontak::latest()->paginate(10);

        // Pesan yang dibuka otomatis ditandai sudah dibaca.
        PesanKontak::where('dibaca', false)->update(['dibaca' => true]);

        return view('admin.pesan-kontak.index', compact('pesan'));
    }
}
