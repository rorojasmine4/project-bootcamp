@extends('layouts.dashboard')
@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')
@section('sidebar-links')
    @php $role = auth()->user()->role->name; @endphp
    @if ($role === 'konveksi') @include('partials.sidebar-konveksi')
    @elseif ($role === 'umkm') @include('partials.sidebar-umkm')
    @else @include('partials.sidebar-admin')
    @endif
@endsection
@section('sidebar-theme', auth()->user()->role->name !== 'admin' ? 'sidebar-light' : '')

@section('content')
<div class="card card-pad">
    @forelse ($notifications as $n)
    <div class="t-item">
        <div class="t-date">{{ $n->created_at->translatedFormat('d M Y, H:i') }}</div>
        <div class="t-text"><b>{{ $n->judul }}</b><br><span class="text-muted">{{ $n->pesan }}</span></div>
    </div>
    @empty
    <p class="text-muted text-center py-4">Belum ada notifikasi.</p>
    @endforelse
</div>
{{ $notifications->links() }}
@endsection
