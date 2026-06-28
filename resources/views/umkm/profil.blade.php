@extends('layouts.dashboard')
@section('title', 'Profil UMKM')
@section('page-title', 'Profil UMKM')
@section('sidebar-links') @include('partials.sidebar-umkm') @endsection
@section('sidebar-theme', 'sidebar-light')

@section('content')
<div class="card card-pad" style="max-width:640px;">
    <form action="{{ route('umkm.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label fw-semibold">Nama UMKM</label><input name="nama_umkm" class="form-control" value="{{ $umkm->nama_umkm }}" required></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Kategori Usaha</label><input name="kategori_usaha" class="form-control" value="{{ $umkm->kategori_usaha }}"></div>
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Kota</label><input name="kota" class="form-control" value="{{ $umkm->kota }}"></div>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Alamat</label><textarea name="alamat" class="form-control" rows="2">{{ $umkm->alamat }}</textarea></div>
        <div class="mb-3"><label class="form-label fw-semibold">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3">{{ $umkm->deskripsi }}</textarea></div>
        <div class="mb-3"><label class="form-label fw-semibold">Logo</label><input type="file" name="logo" accept="image/*" class="form-control"></div>
        <hr>
        <p class="text-muted small">Kosongkan jika tidak ingin mengubah kata sandi.</p>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Kata Sandi Baru</label><input type="password" name="password" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Konfirmasi Kata Sandi</label><input type="password" name="password_confirmation" class="form-control"></div>
        </div>
        <button class="btn btn-forest"><i class="bi bi-save"></i> Simpan Perubahan</button>
    </form>
</div>
@endsection
