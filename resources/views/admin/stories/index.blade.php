@extends('layouts.dashboard')
@section('title', 'Impact Stories')
@section('page-title', 'Kurasi Impact Stories')
@section('sidebar-links') @include('partials.sidebar-admin') @endsection

@section('content')
<div class="row g-3">
    @forelse ($stories as $story)
    <div class="col-md-4">
        <div class="card story-card h-100">
            <div class="story-photo">@if ($story->foto)<img src="{{ asset('storage/'.$story->foto) }}" style="width:100%;height:100%;object-fit:cover;">@endif</div>
            <div class="story-body">
                <h4 class="h6">{{ $story->judul }}</h4>
                <p class="small">{{ $story->cerita }}</p>
                <div class="story-meta mb-2">{{ $story->umkm->nama_umkm ?? '-' }} × {{ $story->konveksi->nama_perusahaan ?? '-' }}</div>
                @if ($story->status_publikasi === 'tampil')<span class="badge text-bg-success">Tayang</span>
                @elseif ($story->status_publikasi === 'menunggu')<span class="badge text-bg-warning">Menunggu</span>
                @else<span class="badge text-bg-danger">Ditolak</span>@endif
                <div class="mt-2">
                    @if ($story->status_publikasi !== 'tampil')
                    <form action="{{ route('admin.stories.publish', $story) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-forest"><i class="bi bi-check-lg"></i> Tayangkan</button></form>
                    @endif
                    @if ($story->status_publikasi !== 'ditolak')
                    <form action="{{ route('admin.stories.reject', $story) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> Tolak</button></form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <p class="text-muted">Belum ada cerita dampak masuk.</p>
    @endforelse
</div>
{{ $stories->links() }}
@endsection
