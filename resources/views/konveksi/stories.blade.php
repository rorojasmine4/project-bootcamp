@extends('layouts.dashboard')
@section('title', 'Impact Stories')
@section('page-title', 'Impact Stories')
@section('page-sub', 'Cerita dampak dari UMKM mitra Anda')
@section('sidebar-links') @include('partials.sidebar-konveksi') @endsection
@section('sidebar-theme', 'sidebar-light')

@section('content')
<div class="row g-3">
    @forelse ($stories as $story)
    <div class="col-md-4">
        <div class="card story-card h-100">
            <div class="story-photo">@if ($story->foto)<img src="{{ asset('storage/'.$story->foto) }}" style="width:100%;height:100%;object-fit:cover;">@endif</div>
            <div class="story-body">
                <h4 class="h6">{{ $story->judul }}</h4>
                <p class="small">{{ $story->cerita }}</p>
                <div class="story-meta"><span>{{ $story->umkm->nama_umkm ?? '-' }}</span></div>
            </div>
        </div>
    </div>
    @empty
    <p class="text-muted">Belum ada cerita dampak yang tayang.</p>
    @endforelse
</div>
{{ $stories->links() }}
@endsection
