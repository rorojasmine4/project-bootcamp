@extends('layouts.dashboard')
@section('title', 'Dashboard Konveksi')
@section('page-title', 'Dashboard Konveksi')
@section('page-sub', 'Kelola kontribusi sisa kain Anda')
@section('sidebar-links') @include('partials.sidebar-konveksi') @endsection
@section('sidebar-theme', 'sidebar-light')
@section('topbar-actions')
  @if ($pengajuanBaru > 0)
    <span class="badge text-bg-warning"><i class="bi bi-bell"></i> {{ $pengajuanBaru }} pengajuan baru</span>
  @endif
  <a href="{{ route('konveksi.kain.create') }}" class="btn btn-forest btn-sm"><i class="bi bi-plus-lg"></i> Upload Sisa Kain</a>
@endsection

@section('content')

{{-- Hero dengan sustainability ring mini --}}
<div class="hero-dash p-4 rounded-4 mb-4 text-white" style="background:linear-gradient(135deg,var(--forest),var(--forest-dark));position:relative;overflow:hidden;">
  <div style="position:absolute;right:-20px;top:-20px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.07);"></div>
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
      <h2 class="fw-semibold mb-1">Halo, {{ $konveksi->nama_perusahaan }} <i class="bi bi-hand-index ms-1"></i></h2>
      <p class="mb-3 opacity-75">Terima kasih telah membantu mengurangi limbah tekstil dan memberdayakan UMKM.</p>
      <a href="{{ route('konveksi.kain.create') }}" class="btn btn-light btn-sm text-dark fw-semibold"><i class="bi bi-plus-lg me-1"></i>Upload Sisa Kain</a>
    </div>
    {{-- Mini ring impact score --}}
    <div class="text-center" style="min-width:100px;">
      @php $circ = 220; $off = $circ - ($circ * $kpi['sustainability_score'] / 100); @endphp
      <svg width="90" height="90" viewBox="0 0 90 90">
        <circle cx="45" cy="45" r="35" fill="none" stroke="rgba(255,255,255,.2)" stroke-width="7"/>
        <circle cx="45" cy="45" r="35" fill="none" stroke="#A5D6A7" stroke-width="7"
          stroke-dasharray="{{ $circ }}" stroke-dashoffset="{{ $off }}"
          stroke-linecap="round" transform="rotate(-90 45 45)"/>
        <text x="45" y="49" text-anchor="middle" fill="white" font-size="14" font-weight="bold">{{ $kpi['sustainability_score'] }}%</text>
      </svg>
      <div class="small opacity-75">Impact Score</div>
    </div>
  </div>
</div>

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-recycle fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ number_format($kpi['kain_tersalurkan_kg']) }} Kg</span><div class="label text-muted">Kain Tersalurkan</div></div></div>
  <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-people fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ $kpi['umkm_terbantu'] }}</span><div class="label text-muted">UMKM Terbantu</div></div></div>
  <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-flower1 fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ $kpi['sustainability_score'] }}/100</span><div class="label text-muted">Sustainability Score</div></div></div>
  <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-star-fill fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ number_format($kpi['impact_score']) }}</span><div class="label text-muted">ReKain Impact Score</div></div></div>
</div>

<div class="row g-3">
  {{-- Limbah Terbaru --}}
  <div class="col-lg-7">
    <div class="card card-pad h-100">
      <div class="section-head"><h3 class="h5 mb-0">Limbah Terbaru</h3><a href="{{ route('konveksi.kain.index') }}" class="view-all">Lihat semua</a></div>
      @forelse ($limbahTerbaru as $k)
      <div class="d-flex align-items-center gap-3 py-2" style="border-bottom:1px dashed var(--hairline);">
        <div style="width:46px;height:46px;border-radius:10px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,var(--sage),var(--forest));">
          @if ($k->foto)<img src="{{ asset('storage/'.$k->foto) }}" style="width:100%;height:100%;object-fit:cover;">@endif
        </div>
        <div class="flex-grow-1">
          <div class="fw-semibold">{{ $k->nama_kain }}</div>
          <div class="text-muted small">{{ number_format($k->berat_kg, 1) }} Kg &middot; {{ $k->created_at->translatedFormat('d M Y') }}</div>
        </div>
        <span class="status-pill {{ $k->status }}">
          {{ $k->status === 'tersalurkan' ? 'Selesai' : ($k->status === 'diajukan' ? 'Menunggu' : 'Tersedia') }}
        </span>
      </div>
      @empty
      <div class="text-center py-4">
        <div style="font-size:2rem;"><i class="bi bi-box-seam"></i></div>
        <div class="small text-muted mt-1">Belum ada limbah yang diunggah.</div>
        <a href="{{ route('konveksi.kain.create') }}" class="btn btn-outline-success btn-sm mt-2">Upload Sekarang</a>
      </div>
      @endforelse
    </div>
  </div>
  {{-- Leaderboard --}}
  <div class="col-lg-5">
    <div class="card card-pad h-100">
      <div class="section-head"><h3 class="h5 mb-0">Leaderboard Kontributor</h3><a href="{{ route('konveksi.leaderboard') }}" class="view-all">Lihat semua</a></div>
      @foreach ($leaderboard as $item)
      <div class="leader-item {{ $item['is_me'] ? 'me' : '' }}">
        <div class="leader-rank">{{ $item['medal'] }}</div>
        <div class="flex-grow-1"><div class="leader-name">{{ $item['nama'] }}</div><div class="leader-sub">{{ $item['is_me'] ? 'Anda' : $item['umkm_terbantu'].' UMKM terbantu' }}</div></div>
        <div class="leader-val">{{ number_format($item['impact_score']) }}</div>
      </div>
      @endforeach
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  {{-- Kontribusi Lingkungan --}}
  <div class="col-lg-7">
    <div class="card card-pad h-100">
      <div class="section-head"><h3 class="h5 mb-0">Kontribusi Lingkungan Anda</h3><span class="badge text-bg-success"><i class="bi bi-flower1 me-1"></i>{{ $kpi['badge_utama'] }}</span></div>
      @php $circumference = 440; $offset = $circumference - ($circumference * $kpi['sustainability_score'] / 100); @endphp
      <div class="ring-wrap">
        <div class="ring">
          <svg width="168" height="168" viewBox="0 0 168 168">
            <circle class="ring-track" cx="84" cy="84" r="70"></circle>
            <circle class="ring-bar" cx="84" cy="84" r="70" stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $offset }}"></circle>
          </svg>
          <div class="ring-center"><span class="stat-number">{{ $kpi['sustainability_score'] }}%</span><span>Impact Score</span></div>
        </div>
        <div>
          <p class="text-muted small">Semakin banyak kontribusi yang diberikan kepada UMKM, semakin tinggi <b>ReKain Impact Score</b> Anda.</p>
          <div class="d-flex flex-column gap-2 mt-2">
            <div class="d-flex justify-content-between align-items-center small">
              <span>Kain tersalurkan</span><span class="fw-semibold">{{ number_format($kpi['kain_tersalurkan_kg']) }} Kg</span>
            </div>
            <div class="progress" style="height:6px;border-radius:4px;">
              <div class="progress-bar" style="width:{{ min(100, $kpi['sustainability_score']) }}%;background:var(--forest);"></div>
            </div>
          </div>
          <a href="{{ route('konveksi.profil') }}" class="btn btn-outline-success btn-sm mt-3">Lihat Detail Skor</a>
        </div>
      </div>
    </div>
  </div>
  {{-- Badge --}}
  <div class="col-lg-5">
    <div class="card card-pad h-100">
      <div class="section-head"><h3 class="h5 mb-0">Pencapaian Anda</h3></div>
      <div class="badge-grid">
        @foreach ($badges as $badge)
        <div class="badge-card {{ $badge['earned'] ? '' : 'locked' }}" style="background:{{ $badge['bg'] }};">
          <span class="icon">{{ $badge['icon'] }}</span>
          <div class="name">{{ $badge['nama'] }}</div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</div>

{{-- Riwayat Penyaluran --}}
<div class="row g-3 mt-1">
  <div class="col-12">
    <div class="card card-pad">
      <div class="section-head"><h3 class="h5 mb-0">Riwayat Penyaluran</h3><a href="{{ route('konveksi.penyaluran.index') }}" class="view-all">Lihat semua</a></div>
      <div class="timeline">
        @forelse ($riwayat as $row)
        <div class="t-item"><div class="t-date">{{ $row['tanggal'] }}</div><div class="t-text"><i class="bi bi-check-circle-fill text-forest me-1"></i>{{ $row['berat_kg'] }} Kg {{ $row['jenis_kain'] }} disalurkan ke {{ $row['umkm'] }}</div></div>
        @empty
        <p class="text-muted small">Belum ada riwayat penyaluran.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>

@endsection
