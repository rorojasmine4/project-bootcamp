<?php

namespace App\Http\Controllers\Konveksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function index(Request $request)
    {
        $konveksi = $request->user()->konveksi;

        $stories = $konveksi->impactStories()
            ->with('umkm')
            ->where('status_publikasi', 'tampil')
            ->latest()
            ->paginate(9);

        return view('konveksi.stories', compact('konveksi', 'stories'));
    }
}
