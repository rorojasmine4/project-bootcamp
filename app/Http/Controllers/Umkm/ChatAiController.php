<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatAiController extends Controller
{
    public function index(Request $request)
    {
        $umkm        = $request->user()->umkm;
        $favoritCount = $umkm->favoritKain()->count();

        return view('umkm.chat-ai', compact('umkm', 'favoritCount'));
    }

    public function kirim(Request $request)
    {
        $request->validate([
            'messages'         => ['required', 'array', 'max:40'],
            'messages.*.role'  => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:2000'],
        ]);

        $messages = $request->input('messages');

        try {
            $response = Http::withHeaders([
                'x-api-key'         => config('services.anthropic.key'),
                'anthropic-version' => '2023-06-01',
                'Content-Type'      => 'application/json',
            ])->timeout(30)->post('https://api.anthropic.com/v1/messages', [
                'model'      => 'claude-sonnet-4-6',
                'max_tokens' => 1024,
                'system'     => 'Kamu adalah asisten AI untuk platform ReKain, platform ekonomi sirkular tekstil Indonesia. '
                    . 'Bantu pengguna UMKM dengan pertanyaan seputar pemanfaatan sisa kain, ide produk kreatif dari kain, '
                    . 'cara mengajukan permintaan kain ke konveksi, tips produksi, dan informasi umum tentang industri tekstil sirkular. '
                    . 'Jawab selalu dalam Bahasa Indonesia dengan ramah, singkat, dan praktis. '
                    . 'Jika pertanyaan di luar topik tekstil dan UMKM, arahkan kembali ke topik tersebut dengan sopan.',
                'messages'   => $messages,
            ]);

            if ($response->failed()) {
                return response()->json([
                    'reply' => 'Maaf, layanan AI sedang tidak tersedia. Coba lagi dalam beberapa saat.',
                ], 200);
            }

            $data  = $response->json();
            $reply = $data['content'][0]['text'] ?? 'Maaf, terjadi kesalahan. Coba lagi.';

            return response()->json(['reply' => $reply]);

        } catch (\Exception $e) {
            return response()->json([
                'reply' => 'Koneksi ke layanan AI gagal. Periksa koneksi internet Anda.',
            ], 200);
        }
    }
}
