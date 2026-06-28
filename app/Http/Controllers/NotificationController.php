<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()->latest()->paginate(15);

        // Notifikasi yang terlihat di halaman ini otomatis ditandai terbaca.
        $request->user()->notifications()->where('dibaca', false)->update(['dibaca' => true]);

        return view('notifikasi.index', compact('notifications'));
    }

    public function markAllRead(Request $request)
    {
        $request->user()->notifications()->where('dibaca', false)->update(['dibaca' => true]);

        return back();
    }
}
