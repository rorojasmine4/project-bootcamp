@extends('layouts.dashboard')
@section('title', 'Chat AI')
@section('page-title', 'Chat AI ReKain')
@section('page-sub', 'Tanya apa saja seputar tekstil, UMKM, dan pemanfaatan kain')
@section('sidebar-links') @include('partials.sidebar-umkm') @endsection
@section('sidebar-theme', 'sidebar-light')

@section('content')
<div class="card card-pad" style="max-width:800px;margin:0 auto;">
    <div id="chatMessages" style="height:420px;overflow-y:auto;display:flex;flex-direction:column;gap:12px;padding-bottom:8px;">
        <div class="d-flex gap-2 align-items-start">
            <div style="width:32px;height:32px;border-radius:50%;background:var(--forest);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-robot text-white small"></i>
            </div>
            <div class="ai-bubble" style="background:var(--paper-2);border:1px solid var(--hairline);border-radius:12px;padding:12px 14px;max-width:85%;font-size:.92rem;line-height:1.6;">
                Halo! Saya asisten AI ReKain. Saya siap membantu Anda seputar:<br>
                🧵 Cara memanfaatkan berbagai jenis sisa kain<br>
                💡 Ide produk dari kain yang tersedia<br>
                📦 Tips mengajukan permintaan kain ke konveksi<br>
                🌱 Informasi ekonomi sirkular tekstil<br><br>
                Ada yang ingin Anda tanyakan?
            </div>
        </div>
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
    margin-left: auto;
}
.ai-bubble p { margin-bottom: 6px; }
.ai-bubble p:last-child { margin-bottom: 0; }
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
const chatBox = document.getElementById('chatMessages');
const userInput = document.getElementById('userInput');
const sendBtn = document.getElementById('sendBtn');
const ANTHROPIC_KEY = ''; // Diisi dari environment atau config

const conversationHistory = [];

userInput.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
    }
});

function appendMessage(content, role) {
    const wrap = document.createElement('div');
    wrap.className = 'd-flex gap-2 align-items-start' + (role === 'user' ? ' justify-content-end' : '');

    if (role === 'assistant') {
        const avatar = document.createElement('div');
        avatar.style.cssText = 'width:32px;height:32px;border-radius:50%;background:var(--forest);display:flex;align-items:center;justify-content:center;flex-shrink:0;';
        avatar.innerHTML = '<i class="bi bi-robot text-white small"></i>';
        wrap.appendChild(avatar);
    }

    const bubble = document.createElement('div');
    bubble.className = role === 'user' ? 'user-bubble' : 'ai-bubble';
    if (role === 'assistant') {
        bubble.style.cssText = 'background:var(--paper-2);border:1px solid var(--hairline);border-radius:12px;padding:12px 14px;max-width:85%;font-size:.92rem;line-height:1.6;';
    }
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
    avatar.style.cssText = 'width:32px;height:32px;border-radius:50%;background:var(--forest);display:flex;align-items:center;justify-content:center;flex-shrink:0;';
    avatar.innerHTML = '<i class="bi bi-robot text-white small"></i>';
    const bubble = document.createElement('div');
    bubble.style.cssText = 'background:var(--paper-2);border:1px solid var(--hairline);border-radius:12px;padding:12px 14px;';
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
    conversationHistory.push({ role: 'user', content: text });
    appendTyping();

    try {
        const res = await fetch('/umkm/chat-ai/kirim', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ messages: conversationHistory })
        });
        const data = await res.json();
        document.getElementById('typingIndicator')?.remove();
        const reply = data.reply || 'Maaf, terjadi kesalahan. Coba lagi.';
        appendMessage(reply, 'assistant');
        conversationHistory.push({ role: 'assistant', content: reply });
    } catch (e) {
        document.getElementById('typingIndicator')?.remove();
        appendMessage('Koneksi gagal. Periksa koneksi internet Anda.', 'assistant');
    }
    sendBtn.disabled = false;
    userInput.focus();
}
</script>
@endsection
