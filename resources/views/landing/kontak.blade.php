@extends('layouts.site')
@section('title', 'Kontak')

@section('content')

<section class="solusi" style="padding-top:60px;">
  <div class="wrap">
    <span class="eyebrow">Hubungi Kami</span>
    <h2>Ada pertanyaan atau ingin berkolaborasi?</h2>
    <p class="lede">Tim ReKain siap membantu — baik untuk pertanyaan seputar pendaftaran, kemitraan, maupun masukan untuk platform ini.</p>

    <div class="row g-4 mt-2">
      <div class="col-lg-7">
        <div class="card card-pad">
          @if (session('status'))
            <div class="alert alert-success"><i class="bi bi-check-circle me-1"></i>{{ session('status') }}</div>
          @endif
          @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
          @endif
          <form action="{{ route('kontak.kirim') }}" method="POST">
            @csrf
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Subjek</label>
              <input type="text" name="subjek" class="form-control" placeholder="Mis. Pertanyaan pendaftaran konveksi" value="{{ old('subjek') }}">
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Pesan</label>
              <textarea name="pesan" class="form-control" rows="5" required>{{ old('pesan') }}</textarea>
            </div>
            <button type="submit" class="btn btn-forest"><i class="bi bi-send"></i> Kirim Pesan</button>
          </form>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card card-pad h-100">
          <h4 class="h6 mb-3">Informasi Kontak</h4>
          <div class="mb-3"><i class="bi bi-envelope text-forest me-2"></i> halo@rekain.id</div>
          <div class="mb-3"><i class="bi bi-telephone text-forest me-2"></i> +62 812-0000-0000</div>
          <div class="mb-3"><i class="bi bi-geo-alt text-forest me-2"></i> Bandung, Jawa Barat, Indonesia</div>
          <hr>
          <h4 class="h6 mb-3">Jam Layanan</h4>
          <div class="text-muted small">Senin–Jumat, 09.00–17.00 WIB</div>
          <hr>
          <h4 class="h6 mb-3">Pertanyaan Cepat?</h4>
          <a href="{{ route('solusi') }}" class="text-forest small d-block mb-1">→ Lihat FAQ di halaman Solusi</a>
          <a href="{{ route('register') }}" class="text-forest small d-block">→ Langsung daftar sebagai mitra</a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
