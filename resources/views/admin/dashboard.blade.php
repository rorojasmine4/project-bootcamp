@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-sub', 'Pantau pertumbuhan dampak ekosistem ReKain')
@section('sidebar-links') @include('partials.sidebar-admin') @endsection
@section('topbar-actions')<span class="badge text-bg-success"><i class="bi bi-flower1 me-1"></i>Periode: {{ $periode }}</span>@endsection

@php
  $trendBadge = function ($value) {
    if ($value === null) return '<span class="trend flat">— bulan lalu kosong</span>';
    if ($value > 0) return '<span class="trend up"><i class="bi bi-arrow-up-short"></i>'.$value.'% dari bulan lalu</span>';
    if ($value < 0) return '<span class="trend down"><i class="bi bi-arrow-down-short"></i>'.abs($value).'% dari bulan lalu</span>';
    return '<span class="trend flat">Sama dengan bulan lalu</span>';
  };
@endphp

@section('content')

{{-- Hero ringkasan ekosistem --}}
<div class="hero-dash p-4 rounded-4 mb-4 text-white" style="background:linear-gradient(135deg,var(--forest),var(--forest-dark));position:relative;overflow:hidden;">
  <div style="position:absolute;right:-20px;top:-20px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.07);"></div>
  <div style="position:absolute;right:50px;bottom:-40px;width:110px;height:110px;border-radius:50%;background:rgba(255,255,255,.05);"></div>
  <h2 class="fw-semibold mb-1">Selamat datang, Admin <i class="bi bi-hand-index ms-1"></i></h2>
  <p class="mb-3 opacity-75">Pantau dan kelola seluruh ekosistem ReKain dari sini.</p>
  <div class="d-flex gap-4 flex-wrap">
    <div><div class="fw-bold fs-5">{{ number_format($kpi['total_disalurkan_kg']) }} Kg</div><div class="small opacity-75">Total tersalurkan</div></div>
    <div style="border-left:1px solid rgba(255,255,255,.2);padding-left:16px;"><div class="fw-bold fs-5">{{ $kpi['konveksi_aktif'] }}</div><div class="small opacity-75">Konveksi aktif</div></div>
    <div style="border-left:1px solid rgba(255,255,255,.2);padding-left:16px;"><div class="fw-bold fs-5">{{ $kpi['umkm_terdaftar'] }}</div><div class="small opacity-75">UMKM terdaftar</div></div>
  </div>
</div>

{{-- KPI Grid --}}
<div class="kpi-grid-5 mb-4">
  <div class="card kpi-card-v2">
    <div class="label">Total Limbah Masuk</div>
    <span class="stat-number">{{ number_format($kpi['total_masuk_kg']) }} Kg</span>
    {!! $trendBadge($kpi['tren_masuk']) !!}
  </div>
  <div class="card kpi-card-v2">
    <div class="label">Limbah Disalurkan</div>
    <span class="stat-number">{{ number_format($kpi['total_disalurkan_kg']) }} Kg</span>
    {!! $trendBadge($kpi['tren_disalurkan']) !!}
  </div>
  <div class="card kpi-card-v2">
    <div class="label">Dalam Proses</div>
    <span class="stat-number">{{ number_format($kpi['dalam_proses_kg']) }} Kg</span>
    {!! $trendBadge($kpi['tren_dalam_proses']) !!}
  </div>
  <div class="card kpi-card-v2">
    <div class="label">Konveksi Aktif</div>
    <span class="stat-number">{{ $kpi['konveksi_aktif'] }}</span>
    <span class="trend up"><i class="bi bi-arrow-up-short"></i>{{ $kpi['konveksi_baru'] }} baru bulan ini</span>
  </div>
  <div class="card kpi-card-v2">
    <div class="label">UMKM Terdaftar</div>
    <span class="stat-number">{{ $kpi['umkm_terdaftar'] }}</span>
    <span class="trend up"><i class="bi bi-arrow-up-short"></i>{{ $kpi['umkm_baru'] }} baru bulan ini</span>
  </div>
</div>

{{-- Grafik --}}
<div class="row g-3 mb-3">
  <div class="col-lg-4">
    <div class="card card-pad h-100">
      <div class="section-head"><h3 class="h5 mb-0">Limbah Masuk per Bulan</h3></div>
      <div class="chart-box" style="height:220px;"><canvas id="chartMasuk"></canvas></div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card card-pad h-100">
      <div class="section-head"><h3 class="h5 mb-0">Limbah Disalurkan per Bulan</h3></div>
      <div class="chart-box" style="height:220px;"><canvas id="chartDisalurkan"></canvas></div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card card-pad h-100">
      <div class="section-head"><h3 class="h5 mb-0">Kategori Kain</h3></div>
      <div class="chart-box" style="height:160px;"><canvas id="chartKategori"></canvas></div>
      <ul class="donut-legend">
        @foreach ($kategoriKain['labels'] as $i => $label)
          @php $colors = ['#2E7D32','#A5D6A7','#D97757','#E3DDCB']; @endphp
          <li><span><span class="dot" style="background:{{ $colors[$i % count($colors)] }};"></span>{{ $label }}</span><span class="pct">{{ $kategoriKain['data'][$i] }}%</span></li>
        @endforeach
      </ul>
    </div>
  </div>
</div>

{{-- Penyaluran Terbaru: hapus onclick show --}}
<div class="card card-pad mt-3">
  <div class="section-head">
    <h3 class="h5 mb-0">Penyaluran Terbaru</h3>
    <a href="{{ route('admin.penyaluran.index') }}" class="view-all">Lihat Semua <i class="bi bi-arrow-right"></i></a>
  </div>
  <div class="table-responsive">
    <table class="table-rekain">
      <thead>
        <tr>
          <th>ID Penyaluran</th>
          <th>Konveksi</th>
          <th>UMKM</th>
          <th>Limbah</th>
          <th>Jumlah</th>
          <th>Status</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
      @forelse ($penyaluranTerbaru as $p)
        {{-- Hapus onclick window.location ke show --}}
        <tr>
          <td class="mono-id">{{ $p->kode }}</td>
          <td>{{ $p->konveksi->nama_perusahaan ?? '-' }}</td>
          <td>{{ $p->umkm->nama_umkm ?? '-' }}</td>
          <td>{{ $p->kain->nama_kain ?? '-' }}</td>
          <td>{{ number_format($p->berat_kg, 1) }} Kg</td>
          <td><span class="status-pill {{ str_replace('_','-',$p->status) }}">{{ $p->status_label }}</span></td>
          <td class="text-muted">{{ optional($p->tanggal_penyaluran)->translatedFormat('d/m/Y') }}</td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data penyaluran.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Aktivitas Terbaru --}}
<div class="card card-pad mt-3">
  <div class="section-head"><h3 class="h5 mb-0">Aktivitas Terbaru</h3></div>
  <div class="timeline">
    @forelse ($aktivitas as $row)
    <div class="t-item"><div class="t-date">{{ $row['tanggal'] }}</div><div class="t-text">{{ $row['teks'] }}</div></div>
    @empty
    <p class="text-muted small">Belum ada aktivitas.</p>
    @endforelse
  </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
const forest='#2E7D32', sage='#A5D6A7', terracotta='#D97757', ink='#6B7280';
Chart.defaults.font.family="'Plus Jakarta Sans', sans-serif";
Chart.defaults.color=ink;
new Chart(document.getElementById('chartMasuk'), {
  type:'bar',
  data:{ labels: @json($grafik['masuk']['labels']), datasets:[{label:'Kg Masuk', data: @json($grafik['masuk']['data']), backgroundColor: terracotta, borderRadius:6}] },
  options:{plugins:{legend:{display:false}}, scales:{y:{grid:{color:'#E3DDCB'}}, x:{grid:{display:false}}}}
});
new Chart(document.getElementById('chartDisalurkan'), {
  type:'bar',
  data:{ labels: @json($grafik['disalurkan']['labels']), datasets:[{label:'Kg Disalurkan', data: @json($grafik['disalurkan']['data']), backgroundColor: forest, borderRadius:6}] },
  options:{plugins:{legend:{display:false}}, scales:{y:{grid:{color:'#E3DDCB'}}, x:{grid:{display:false}}}}
});
new Chart(document.getElementById('chartKategori'), {
  type:'doughnut',
  data:{ labels: @json($kategoriKain['labels']), datasets:[{data: @json($kategoriKain['data']), backgroundColor:[forest,sage,terracotta,'#E3DDCB']}] },
  options:{plugins:{legend:{display:false}}, cutout:'70%'}
});
</script>
@endpush
