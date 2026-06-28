<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        $umkm = $request->user()->umkm;

        return view('umkm.profil', compact('umkm'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $umkm = $user->umkm;

        $data = $request->validate([
            'nama_umkm'      => ['required', 'string', 'max:150'],
            'kategori_usaha' => ['nullable', 'string', 'max:100'],
            'kota'           => ['nullable', 'string', 'max:100'],
            'alamat'         => ['nullable', 'string', 'max:500'],
            'deskripsi'      => ['nullable', 'string', 'max:1000'],
            'logo'           => ['nullable', 'image', 'max:4096'],
            'password'       => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logo', 'public');
        }

        $umkm->update(collect($data)->except('password')->toArray());

        if (! empty($data['password'])) {
            $user->update(['password' => Hash::make($data['password'])]);
        }
        $user->update(['name' => $data['nama_umkm']]);

        return back()->with('status', 'Profil UMKM berhasil diperbarui.');
    }
}
