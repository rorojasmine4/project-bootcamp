@extends('layouts.dashboard')
@section('title', 'Detail Penyaluran')
@section('page-title', 'Detail Penyaluran')
@section('sidebar-links') @include('partials.sidebar-konveksi') @endsection
@section('sidebar-theme', 'sidebar-light')

@section('content')
<a href="{{ route('konveksi.penyaluran.index') }}" class="d-inline-flex align-items-center gap-1 text-muted mb-3 text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali</a>

@php $showMarkSelesaiAction = true; @endphp
@include('partials.penyaluran-detail')
@endsection
