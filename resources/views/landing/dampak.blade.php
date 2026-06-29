@extends('layouts.site')
@section('title', 'Dampak')

@section('content')

<section class="impact" style="padding-top:60px;">
  <div class="wrap">
    <span class="eyebrow" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.2);">Dampak Bersama</span>
    <h2>Angka yang tumbuh setiap kain tersalurkan</h2>
    <p class="lede">Setiap mitra yang bergabung menambah skala dampak lingkungan dan sosial ReKain — semua angka di bawah ini diambil langsung dari data platform.</p>

    <div class="impact-grid">
      <div class="impact-card">
        <div class="icon"><i class="bi bi-recycle"></i></div>
        <div class="stat-number">{{ number_format($impact['total_kain_kg']) }} Kg</div>
        <div class="label">Kain Tersalurkan</div>
      </div>
      <div class="impact-card">
        <div class="icon"><i class="bi bi-people"></i></div>
        <div class="stat-number">{{ $impact['total_umkm'] }}</div>
        <div class="label">UMKM Terverifikasi</div>
      </div>
      <div class="impact-card">
        <div class="icon"><i class="bi bi-building"></i></div>
        <div class="stat-number">{{ $impact['total_konveksi'] }}</div>
        <div class="label">Konveksi Terverifikasi</div>
      </div>
      <div class="impact-card">
        <div class="icon"><i class="bi bi-flower1"></i></div>
        <div class="stat-number">{{ $impact['utilisasi_persen'] }}%</div>
        <div class="label">Tingkat Pemanfaatan Kain</div>
      </div>
    </div>
  </div>
</section>

<!-- ============ BREAKDOWN PER KATEGORI ============ -->
<section class="solusi" style="padding-top:60px;">
  <div class="wrap">
    <span class="eyebrow">Rincian Kontribusi</span>
    <h2>Kain tersalurkan per kategori</h2>
    <div class="card card-pad mt-4" style="max-width:760px;">
      @forelse ($kategoriBreakdown as $k)
      <div class="mb-3">
        <div class="d-flex justify-content-between small mb-1">
          <span class="fw-semibold">{{ $k->nama_kategori }}</span>
          <span class="text-muted">{{ number_format($k->kain_sum_berat_kg ?? 0) }} Kg</span>
        </div>
        <div class="progress" style="height:10px;border-radius:6px;">
          <div class="progress-bar" style="width:{{ round((($k->kain_sum_berat_kg ?? 0) / $maxKategori) * 100) }}%;background:var(--forest);"></div>
        </div>
      </div>
      @empty
      <p class="text-muted">Belum ada data kategori kain.</p>
      @endforelse
    </div>
  </div>
</section>

<!-- ============ TOP KONTRIBUTOR ============ -->
<section class="stories" style="padding-top:60px;">
  <div class="wrap">
    <span class="eyebrow">Kontributor Teratas</span>
    <h2>Konveksi dengan Impact Score tertinggi</h2>
    <div class="card card-pad mt-4" style="max-width:680px;">
      @forelse ($topKonveksi as $i => $k)
      <div class="leader-item">
        <div class="leader-rank"><i class="bi {{ $i === 0 ? 'bi-trophy-fill' : ($i === 1 ? 'bi-award-fill' : ($i === 2 ? 'bi-star-fill' : 'bi-circle-fill')) }}"></i></div>
        <div class="flex-grow-1 leader-name">{{ $k->nama_perusahaan }}</div>
        <div class="leader-val">{{ number_format($k->impact_score) }} pts</div>
      </div>
      @empty
      <p class="text-muted">Belum ada konveksi terdaftar.</p>
      @endforelse
    </div>
    <div class="text-center mt-4">
      <a href="{{ route('register', ['role' => 'konveksi']) }}" class="btn btn-primary">Ikut Berkontribusi</a>
    </div>
  </div>
</section>

@endsection
