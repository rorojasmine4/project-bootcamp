@extends('layouts.dashboard')

@section('title', $title)

@section('sidebar')
    @include($sidebar)
@endsection

@section('topbar')
    <div>
        <div style="font-weight:700;">{{ $title }}</div>
        <div style="font-size:.82rem;color:var(--ink-soft);">Halaman ini sedang dikembangkan</div>
    </div>
@endsection

@section('content')
<div class="card card-pad" style="text-align:center;padding:64px 32px;">
    <div style="font-size:2.2rem;margin-bottom:14px;"><i class="bi bi-scissors"></i></div>
    <h3>{{ $title }} segera hadir</h3>
    <p style="color:#475569;max-width:420px;margin:0 auto;">Modul ini sedang dirajut oleh tim ReKain. Sambil menunggu, jelajahi ringkasan dampak Anda di halaman Beranda.</p>
</div>
@endsection
