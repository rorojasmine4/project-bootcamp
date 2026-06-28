<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImpactStory;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function index(Request $request)
    {
        $stories = ImpactStory::with(['umkm.user', 'konveksi'])
            ->latest()
            ->paginate(10);

        return view('admin.stories.index', compact('stories'));
    }

    public function publish(ImpactStory $story)
    {
        $story->update(['status_publikasi' => 'tampil']);

        NotificationService::send(
            $story->umkm->user ?? null,
            'Cerita dampak tayang',
            'Cerita dampak "'.$story->judul.'" yang Anda kirim sudah tayang di landing page ReKain. Terima kasih sudah berbagi!'
        );

        return back()->with('status', 'Cerita dampak ditayangkan di landing page.');
    }

    public function reject(ImpactStory $story)
    {
        $story->update(['status_publikasi' => 'ditolak']);

        NotificationService::send(
            $story->umkm->user ?? null,
            'Cerita dampak tidak ditayangkan',
            'Mohon maaf, cerita dampak "'.$story->judul.'" belum dapat kami tayangkan. Anda dapat mengirim cerita baru kapan saja.'
        );

        return back()->with('status', 'Cerita dampak ditolak.');
    }
}
