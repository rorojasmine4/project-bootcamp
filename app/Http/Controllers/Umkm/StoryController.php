<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\ImpactStory;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function index(Request $request)
    {
        $umkm    = $request->user()->umkm;
        $stories = $umkm->impactStories()->latest()->paginate(9);

        return view('umkm.stories.index', compact('umkm', 'stories'));
    }

    public function store(Request $request)
    {
        // Foto sekarang WAJIB diisi
        $data = $request->validate([
            'judul'  => ['nullable', 'string', 'max:150'],
            'cerita' => ['required', 'string', 'max:1000'],
            'foto'   => ['required', 'image', 'max:4096'],
        ], [
            'foto.required' => 'Foto produk wajib diunggah untuk berbagi cerita dampak.',
            'foto.image'    => 'File yang diunggah harus berupa gambar (JPG, PNG, dll).',
            'foto.max'      => 'Ukuran foto maksimal 4MB.',
        ]);

        $umkm     = $request->user()->umkm;
        $fotoPath = $request->file('foto')->store('impact-stories', 'public');

        ImpactStory::create([
            'umkm_id'          => $umkm->id,
            'judul'            => $data['judul'] ?? 'Cerita dampak dari ' . $umkm->nama_umkm,
            'cerita'           => $data['cerita'],
            'foto'             => $fotoPath,
            'status_publikasi' => 'menunggu',
        ]);

        return back()->with('status', 'Cerita dampak berhasil dikirim dan menunggu kurasi admin. Terima kasih!');
    }
}
