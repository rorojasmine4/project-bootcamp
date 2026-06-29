<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\ChatHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatAiController extends Controller
{
    public function index(Request $request)
    {
        $umkm         = $request->user()->umkm;
        $favoritCount = $umkm->favoritKain()->count();

        // Ambil riwayat chat dari database (maks 50 pesan terakhir)
        $riwayat = ChatHistory::where('umkm_id', $umkm->id)
            ->orderBy('created_at', 'asc')
            ->take(50)
            ->get();

        return view('umkm.chat-ai', compact('umkm', 'favoritCount', 'riwayat'));
    }

    public function kirim(Request $request)
    {
        $request->validate([
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        $umkm  = $request->user()->umkm;
        $pesan = $request->input('pesan');

        // Simpan pesan user ke database
        ChatHistory::create([
            'umkm_id' => $umkm->id,
            'role'    => 'user',
            'content' => $pesan,
        ]);

        // Ambil history percakapan dari database untuk konteks
        $history = ChatHistory::where('umkm_id', $umkm->id)
            ->orderBy('created_at', 'asc')
            ->take(20)
            ->get()
            ->map(fn ($c) => [
                'role'    => $c->role,
                'content' => $c->content,
            ])->toArray();

        // Buat payload untuk Groq
        $payload = [
            [
                'role'    => 'system',
                'content' => 'Kamu adalah asisten AI untuk platform ReKain, platform ekonomi sirkular tekstil Indonesia. '
                    . 'Bantu pengguna UMKM dengan pertanyaan seputar pemanfaatan sisa kain, ide produk kreatif dari kain, '
                    . 'cara mengajukan permintaan kain ke konveksi, tips produksi, dan informasi umum tentang industri tekstil sirkular. '
                    . 'Jawab selalu dalam Bahasa Indonesia dengan ramah, singkat, dan praktis.',
            ],
            ...$history,
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.groq.key'),
                'Content-Type'  => 'application/json',
            ])->timeout(30)->post('https://api.groq.com/openai/v1/chat/completions', [
                'model'       => 'llama-3.3-70b-versatile',
                'messages'    => $payload,
                'max_tokens'  => 1024,
                'temperature' => 0.7,
            ]);

            if ($response->failed()) {
                // Hapus pesan user yang baru disimpan kalau AI gagal
                ChatHistory::where('umkm_id', $umkm->id)
                    ->latest()->first()?->delete();

                return response()->json([
                    'reply' => 'Maaf, layanan AI sedang tidak tersedia. Coba lagi dalam beberapa saat.',
                    'error' => true,
                ]);
            }

            $data  = $response->json();
            $reply = $data['choices'][0]['message']['content'] ?? 'Maaf, terjadi kesalahan.';

            // Simpan balasan AI ke database
            ChatHistory::create([
                'umkm_id' => $umkm->id,
                'role'    => 'assistant',
                'content' => $reply,
            ]);

            return response()->json(['reply' => $reply, 'error' => false]);

        } catch (\Exception $e) {
            return response()->json([
                'reply' => 'Koneksi ke layanan AI gagal. Periksa koneksi internet Anda.',
                'error' => true,
            ]);
        }
    }

    public function hapus(Request $request)
    {
        $umkm = $request->user()->umkm;
        ChatHistory::where('umkm_id', $umkm->id)->delete();

        return response()->json(['ok' => true]);
    }
}
