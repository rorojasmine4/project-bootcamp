@extends('layouts.dashboard')
@section('title', 'Leaderboard Kontributor')
@section('page-title', 'Leaderboard Kontributor')
@section('sidebar-links') @include('partials.sidebar-konveksi') @endsection
@section('sidebar-theme', 'sidebar-light')

@section('content')
<div class="card card-pad">
    @foreach ($leaderboard as $i => $item)
    <div class="leader-item {{ $item->id === $konveksi->id ? 'me' : '' }}">
        <div class="leader-rank">{{ $i === 0 ? '🥇' : ($i === 1 ? '🥈' : ($i === 2 ? '🥉' : $i + 1)) }}</div>
        <div class="flex-grow-1"><div class="leader-name">{{ $item->nama_perusahaan }}</div><div class="leader-sub">{{ $item->kota }}</div></div>
        <div class="leader-val">{{ number_format($item->impact_score) }}</div>
    </div>
    @endforeach
</div>
@endsection
