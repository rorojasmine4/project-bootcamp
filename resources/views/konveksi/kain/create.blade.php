@extends('layouts.dashboard')
@section('title', 'Upload Sisa Kain')
@section('page-title', 'Upload Sisa Kain')
@section('page-sub', 'Tambahkan sisa kain baru ke katalog')
@section('sidebar-links') @include('partials.sidebar-konveksi') @endsection
@section('sidebar-theme', 'sidebar-light')

@section('content')
@if (($konveksi->status_verifikasi ?? null) !== 'terverifikasi')
<div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i>Akun konveksi Anda belum terverifikasi oleh admin. Anda masih bisa mengisi form ini, tapi kain baru bisa tampil di katalog setelah akun diverifikasi.</div>
@endif
<div class="card card-pad" style="max-width:640px;">
    <form action="{{ route('konveksi.kain.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3"><label class="form-label fw-semibold">Nama Kain</label><input name="nama_kain" class="form-control" value="{{ old('nama_kain') }}" required></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Kategori</label>
                <select name="kategori_kain_id" class="form-select" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)<option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Warna</label><input name="warna" class="form-control"></div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Berat (Kg)</label><input type="number" step="0.1" name="berat_kg" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Ukuran</label><input name="ukuran" class="form-control" placeholder="contoh: 2x1.4 m"></div>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3"></textarea></div>
        <div class="mb-3"><label class="form-label fw-semibold">Foto</label><input type="file" name="foto" accept="image/*" class="form-control"></div>
        <button class="btn btn-forest"><i class="bi bi-cloud-upload"></i> Simpan ke Katalog</button>
        <a href="{{ route('konveksi.kain.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
