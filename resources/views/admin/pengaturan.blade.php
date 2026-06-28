@extends('layouts.dashboard')
@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan Akun')
@section('sidebar-links') @include('partials.sidebar-admin') @endsection

@section('content')
<div class="card card-pad" style="max-width:560px;">
    <form action="{{ route('admin.pengaturan.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label fw-semibold">Nama</label><input name="name" class="form-control" value="{{ auth()->user()->name }}" required></div>
        <div class="mb-3"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}" required></div>
        <hr>
        <p class="text-muted small">Kosongkan jika tidak ingin mengubah kata sandi.</p>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Kata Sandi Baru</label><input type="password" name="password" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Konfirmasi</label><input type="password" name="password_confirmation" class="form-control"></div>
        </div>
        <button class="btn btn-forest"><i class="bi bi-save"></i> Simpan</button>
    </form>
</div>
@endsection
