<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\ImpactStory;

/**
 * StubController menampilkan placeholder "segera hadir" untuk halaman
 * turunan dashboard yang belum dibangun penuh pada iterasi desain ini
 * (contoh: Katalog Sisa Kain, Pengajuan Masuk, Leaderboard penuh, dll).
 *
 * Setiap method hanya mengisi sidebar + judul halaman secara dinamis
 * berdasarkan nama route, sehingga seluruh tautan pada sidebar tetap
 * berfungsi tanpa error route-not-found. Ganti tiap stub ini dengan
 * controller berdedikasi begitu modul terkait mulai dikembangkan.
 */
class StubController extends Controller
{
    protected function titleFromRoute(): string
    {
        return Str::of(request()->route()->getName())
            ->afterLast('.')
            ->headline();
    }

    public function konveksi(Request $request)
    {
        $konveksi = $request->user()?->konveksi;
        return view('dashboard.stub', [
            'sidebar' => 'partials.sidebar-konveksi',
            'title'   => $this->titleFromRoute(),
            'konveksi'=> $konveksi,
        ]);
    }

    public function umkm(Request $request)
    {
        $umkm = $request->user()?->umkm;
        return view('dashboard.stub', [
            'sidebar' => 'partials.sidebar-umkm',
            'title'   => $this->titleFromRoute(),
            'umkm'    => $umkm,
        ]);
    }

    public function admin(Request $request)
    {
        return view('dashboard.stub', [
            'sidebar' => 'partials.sidebar-admin',
            'title'   => $this->titleFromRoute(),
        ]);
    }

    /**
     * Simpan cerita dampak yang diunggah UMKM. Cerita masuk dengan status
     * "menunggu" sampai dikurasi oleh admin sebelum tampil di landing page.
     */
    public function storeStory(Request $request)
    {
        $data = $request->validate([
            'cerita' => ['required', 'string', 'max:1000'],
            'foto'   => ['nullable', 'image', 'max:4096'],
        ]);

        $umkm = $request->user()->umkm;

        $fotoPath = $request->hasFile('foto')
            ? $request->file('foto')->store('impact-stories', 'public')
            : null;

        ImpactStory::create([
            'umkm_id'          => $umkm->id,
            'judul'            => 'Cerita dampak dari ' . $umkm->nama_umkm,
            'cerita'           => $data['cerita'],
            'foto'             => $fotoPath,
            'status_publikasi' => 'menunggu',
        ]);

        return redirect()
            ->route('umkm.dashboard')
            ->with('status', 'Cerita dampak terkirim dan menunggu kurasi admin. Terima kasih!');
    }
}
