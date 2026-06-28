@extends('layouts.dashboard')
@section('title', 'Mitra Konveksi')
@section('page-title', 'Mitra Konveksi')
@section('sidebar-links') @include('partials.sidebar-umkm') @endsection
@section('sidebar-theme', 'sidebar-light')

@section('content')
<div class="row g-3">
    @forelse ($mitra as $m)
    <div class="col-md-4">
        <div class="card card-pad h-100">
            <h4 class="h6">{{ $m->nama_perusahaan }}</h4>
            <div class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> {{ $m->kota ?? '-' }}</div>
            <div class="kain-meta mb-2">
                <span class="tag">Impact {{ number_format($m->impact_score) }}</span>
                <span class="tag">{{ $m->total_ke_saya }}x ke Anda</span>
            </div>
        </div>
    </div>
    @empty
    <p class="text-muted">Belum ada konveksi terverifikasi.</p>
    @endforelse
</div>
{{ $mitra->links() }}
@endsection
