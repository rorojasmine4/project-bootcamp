@extends('layouts.dashboard')
@section('title', 'Edit Kain')
@section('page-title', 'Edit Kain')
@section('sidebar-links') @include('partials.sidebar-konveksi') @endsection
@section('sidebar-theme', 'sidebar-light')

@section('content')
<div class="card card-pad" style="max-width:640px;">
    <form action="{{ route('konveksi.kain.update', $kain) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label fw-semibold">Nama Kain</label><input name="nama_kain" class="form-control" value="{{ $kain->nama_kain }}" required></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Kategori</label>
                <select name="kategori_kain_id" class="form-select" required>
                    @foreach ($kategori as $k)<option value="{{ $k->id }}" {{ $kain->kategori_kain_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Warna</label><input name="warna" class="form-control" value="{{ $kain->warna }}"></div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Berat (Kg)</label><input type="number" step="0.1" name="berat_kg" class="form-control" value="{{ $kain->berat_kg }}" required></div>
            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Ukuran</label><input name="ukuran" class="form-control" value="{{ $kain->ukuran }}"></div>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
                <option value="tersedia" {{ $kain->status=='tersedia'?'selected':'' }}>Tersedia</option>
                <option value="diajukan" {{ $kain->status=='diajukan'?'selected':'' }}>Diajukan</option>
                <option value="tersalurkan" {{ $kain->status=='tersalurkan'?'selected':'' }}>Tersalurkan</option>
            </select>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3">{{ $kain->deskripsi }}</textarea></div>
        <div class="mb-3"><label class="form-label fw-semibold">Ganti Foto</label><input type="file" name="foto" accept="image/*" class="form-control"></div>
        <button class="btn btn-forest"><i class="bi bi-save"></i> Simpan Perubahan</button>
        <a href="{{ route('konveksi.kain.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
