<?php

namespace App\Http\Controllers\Konveksi;

use App\Http\Controllers\Controller;
use App\Models\Konveksi;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $konveksi = $request->user()->konveksi;

        $leaderboard = Konveksi::orderByDesc('impact_score')->get();

        return view('konveksi.leaderboard', compact('konveksi', 'leaderboard'));
    }
}
