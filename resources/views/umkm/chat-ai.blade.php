@extends('layouts.dashboard')
@section('title', 'Chat AI')
@section('page-title', 'Chat AI ReKain')
@section('page-sub', 'Tanya apa saja seputar tekstil, UMKM, dan pemanfaatan kain')
@section('sidebar-links') @include('partials.sidebar-umkm') @endsection
@section('sidebar-theme', 'sidebar-light')
@section('sidebar-foot'){{ $umkm->nama_umkm ?? 'UMKM' }}@endsection
@section('topbar-actions')
    @if ($riwayat->count() > 0)
    <button class="btn btn-outline-danger btn-sm" onclick="hapusRiwayat()">
        <i class="bi bi-trash me-1"></i>Hapus Riwayat
    </button>
    @endif
@endsection

@section('content')
<div class="card card-pad" style="max-width:800px;margin:0 auto;">
    <div id="chatMessages" style="height:460px;overflow-y:auto;display:flex;flex-direction:column;gap:12px;padding:4px 0 8px;">

        {{-- Pesan sambutan --}}
        @if ($riwayat->count() === 0)
        <div class="d-flex gap-2 align-items-start">
            <div style="width:34px;height:34px;border-radius:50%;background:var(--forest);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-robot text-white small"></i>
            </div>
            <div class="ai-bubble">
                Halo! Saya asisten AI ReKain. Saya siap membantu Anda seputar:<br>
                <i class="bi bi-scissors me-1"></i> Cara memanfaatkan berbagai jenis sisa kain<br>
                <i class="bi bi-lightbulb me-1"></i> Ide produk dari kain yang tersedia<br>
                <i class="bi bi-box-seam me-1"></i> Tips mengajukan permintaan kain ke konveksi<br>
                <i class="bi bi-flower1 me-1"></i> Informasi ekonomi sirkular tekstil<br><br>
                Ada yang ingin Anda tanyakan?
            </div>
        </div>
        @endif

        {{-- Load riwayat dari database --}}
        @foreach ($riwayat as $chat)
        @if ($chat->role === 'user')
        <div class="d-flex justify-content-end">
            <div class="user-bubble">{{ $chat->content }}</div>
        </div>
        @else
        <div class="d-flex gap-2 align-items-start">
            <div style="width:34px;height:34px;border-radius:50%;background:var(--forest);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-robot text-white small"></i>
            </div>
            <div class="ai-bubble">{!! nl2br(e($chat->content)) !!}</div>
        </div>
        @endif
        @endforeach

    </div>

    <div class="border-top pt-3 mt-2">
        <div class="input-group">
            <textarea id="userInput" class="form-control" rows="2"
                placeholder="Ketik pertanyaan Anda..." style="resize:none;border-radius:10px 0 0 10px;"></textarea>
            <button class="btn btn-forest" id="sendBtn" onclick="sendMessage()" style="border-radius:0 10px 10px 0;">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>
        <div class="text-muted small mt-1">Tekan Enter untuk kirim, Shift+Enter untuk baris baru</div>
    </div>
</div>

<style>
.user-bubble {
    background: var(--forest);
    color: white;
    border-radius: 12px;
    padding: 12px 14px;
    max-width: 85%;
    font-size: .92rem;
    line-height: 1.6;
}
.ai-bubble {
    background: var(--paper-2);
    border: 1px solid var(--hairline);
    border-radius: 12px;
    padding: 12px 14px;
    max-width: 85%;
    font-size: .92rem;
    line-height: 1.6;
}
.typing-dots span {
    display: inline-block;
    width: 6px; height: 6px;
    background: var(--ink-soft);
    border-radius: 50%;
    animation: bounce 1.2s infinite;
    margin: 0 2px;
}
.typing-dots span:nth-child(2) { animation-delay: .2s; }
.typing-dots span:nth-child(3) { animation-delay: .4s; }
@keyframes bounce { 0%,80%,100%{transform:translateY(0)} 40%{transform:translateY(-6px)} }
</style>

<script>
const chatBox    = document.getElementById('chatMessages');
const userInput  = document.getElementById('userInput');
const sendBtn    = document.getElementById('sendBtn');
const csrfToken  = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// Scroll ke bawah saat halaman load
chatBox.scrollTop = chatBox.scrollHeight;

userInput.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
    }
});

function appendMessage(content, role) {
    const wrap = document.createElement('div');
    wrap.className = role === 'user' ? 'd-flex justify-content-end' : 'd-flex gap-2 align-items-start';

    if (role === 'assistant') {
        const avatar = document.createElement('div');
        avatar.style.cssText = 'width:34px;height:34px;border-radius:50%;background:var(--forest);display:flex;align-items:center;justify-content:center;flex-shrink:0;';
        avatar.innerHTML = '<i class="bi bi-robot text-white small"></i>';
        wrap.appendChild(avatar);
    }

    const bubble = document.createElement('div');
    bubble.className = role === 'user' ? 'user-bubble' : 'ai-bubble';
    bubble.innerHTML = content.replace(/\n/g, '<br>');
    wrap.appendChild(bubble);
    chatBox.appendChild(wrap);
    chatBox.scrollTop = chatBox.scrollHeight;
    return bubble;
}

function appendTyping() {
    const wrap = document.createElement('div');
    wrap.className = 'd-flex gap-2 align-items-start';
    wrap.id = 'typingIndicator';
    const avatar = document.createElement('div');
    avatar.style.cssText = 'width:34px;height:34px;border-radius:50%;background:var(--forest);display:flex;align-items:center;justify-content:center;flex-shrink:0;';
    avatar.innerHTML = '<i class="bi bi-robot text-white small"></i>';
    const bubble = document.createElement('div');
    bubble.className = 'ai-bubble';
    bubble.innerHTML = '<div class="typing-dots"><span></span><span></span><span></span></div>';
    wrap.appendChild(avatar);
    wrap.appendChild(bubble);
    chatBox.appendChild(wrap);
    chatBox.scrollTop = chatBox.scrollHeight;
}

async function sendMessage() {
    const text = userInput.value.trim();
    if (!text) return;

    userInput.value = '';
    sendBtn.disabled = true;
    appendMessage(text, 'user');
    appendTyping();

    try {
        const res = await fetch('{{ route("umkm.chat-ai.kirim") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ pesan: text }),
        });
        const data = await res.json();
        document.getElementById('typingIndicator')?.remove();
        appendMessage(data.reply, 'assistant');
    } catch (e) {
        document.getElementById('typingIndicator')?.remove();
        appendMessage('Koneksi gagal. Periksa koneksi internet Anda.', 'assistant');
    }

    sendBtn.disabled = false;
    userInput.focus();
}

async function hapusRiwayat() {
    if (!confirm('Hapus semua riwayat chat?')) return;
    await fetch('{{ route("umkm.chat-ai.hapus") }}', {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken },
    });
    location.reload();
}
</script>
@endsection
