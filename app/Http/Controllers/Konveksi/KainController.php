<?php

namespace App\Http\Controllers\Konveksi;

use App\Http\Controllers\Controller;
use App\Models\Kain;
use App\Models\KategoriKain;
use Illuminate\Http\Request;

class KainController extends Controller
{
    public function index(Request $request)
    {
        $konveksi = $request->user()->konveksi;

        $kain = Kain::where('konveksi_id', $konveksi->id)
            ->with('kategori')
            ->latest()
            ->paginate(10);

        return view('konveksi.kain.index', compact('konveksi', 'kain'));
    }

    public function create(Request $request)
    {
        $konveksi = $request->user()->konveksi;
        $kategori = KategoriKain::orderBy('nama_kategori')->get();

        return view('konveksi.kain.create', compact('konveksi', 'kategori'));
    }

    public function store(Request $request)
    {
        $konveksi = $request->user()->konveksi;

        if ($konveksi->status_verifikasi !== 'terverifikasi') {
            return redirect()->route('konveksi.kain.create')->withErrors([
                'verifikasi' => 'Akun konveksi Anda belum terverifikasi oleh admin. Anda belum dapat mengunggah kain ke katalog.',
            ]);
        }

        $data = $request->validate([
            'kategori_kain_id' => ['required', 'exists:kategori_kain,id'],
            'nama_kain'        => ['required', 'string', 'max:150'],
            'warna'            => ['nullable', 'string', 'max:60'],
            'berat_kg'         => ['required', 'numeric', 'min:0.1'],
            'ukuran'           => ['nullable', 'string', 'max:60'],
            'deskripsi'        => ['nullable', 'string', 'max:1000'],
            'foto'             => ['nullable', 'image', 'max:4096'],
        ]);

        $data['konveksi_id'] = $konveksi->id;
        $data['status'] = 'tersedia';

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kain', 'public');
        }

        Kain::create($data);

        return redirect()->route('konveksi.kain.index')->with('status', 'Sisa kain berhasil diunggah ke katalog.');
    }

    public function edit(Request $request, Kain $kain)
    {
        $this->authorizeOwnership($request, $kain);
        $kategori = KategoriKain::orderBy('nama_kategori')->get();

        return view('konveksi.kain.edit', compact('kain', 'kategori'));
    }

    public function update(Request $request, Kain $kain)
    {
        $this->authorizeOwnership($request, $kain);

        $data = $request->validate([
            'kategori_kain_id' => ['required', 'exists:kategori_kain,id'],
            'nama_kain'        => ['required', 'string', 'max:150'],
            'warna'            => ['nullable', 'string', 'max:60'],
            'berat_kg'         => ['required', 'numeric', 'min:0.1'],
            'ukuran'           => ['nullable', 'string', 'max:60'],
            'deskripsi'        => ['nullable', 'string', 'max:1000'],
            'status'           => ['required', 'in:tersedia,diajukan,tersalurkan'],
            'foto'             => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kain', 'public');
        }

        $kain->update($data);

        return redirect()->route('konveksi.kain.index')->with('status', 'Data kain berhasil diperbarui.');
    }

    public function destroy(Request $request, Kain $kain)
    {
        $this->authorizeOwnership($request, $kain);
        $kain->delete();

        return redirect()->route('konveksi.kain.index')->with('status', 'Kain dihapus dari katalog.');
    }

    protected function authorizeOwnership(Request $request, Kain $kain): void
    {
        abort_unless($kain->konveksi_id === $request->user()->konveksi->id, 403);
    }
}
