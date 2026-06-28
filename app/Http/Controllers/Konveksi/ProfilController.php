<?php

namespace App\Http\Controllers\Konveksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        $konveksi = $request->user()->konveksi;

        return view('konveksi.profil', compact('konveksi'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $konveksi = $user->konveksi;

        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:150'],
            'kota'            => ['nullable', 'string', 'max:100'],
            'alamat'          => ['nullable', 'string', 'max:500'],
            'deskripsi'       => ['nullable', 'string', 'max:1000'],
            'logo'            => ['nullable', 'image', 'max:4096'],
            'password'        => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logo', 'public');
        }

        $konveksi->update(collect($data)->except('password')->toArray());

        if (! empty($data['password'])) {
            $user->update(['password' => Hash::make($data['password'])]);
        }
        $user->update(['name' => $data['nama_perusahaan']]);

        return back()->with('status', 'Profil konveksi berhasil diperbarui.');
    }
}
