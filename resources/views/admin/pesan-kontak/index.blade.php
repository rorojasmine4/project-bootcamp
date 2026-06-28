@extends('layouts.dashboard')
@section('title', 'Pesan Kontak')
@section('page-title', 'Pesan Kontak Masuk')
@section('sidebar-links') @include('partials.sidebar-admin') @endsection

@section('content')
<div class="card card-pad">
    @forelse ($pesan as $p)
    <div class="t-item">
        <div class="t-date">{{ $p->created_at->translatedFormat('d M Y, H:i') }}</div>
        <div class="t-text">
            <b>{{ $p->nama }}</b> <span class="text-muted">({{ $p->email }})</span><br>
            @if ($p->subjek)<span class="fw-semibold">{{ $p->subjek }}</span><br>@endif
            {{ $p->pesan }}
        </div>
    </div>
    @empty
    <p class="text-muted text-center py-4">Belum ada pesan masuk.</p>
    @endforelse
</div>
{{ $pesan->links() }}
@endsection
