@extends('layouts.site')
@section('title', 'Tentang ReKain')

@section('content')

<!-- ===== HERO SECTION ===== -->
<section style="padding:60px 0 40px;">
  <div class="wrap text-center">
    <span class="eyebrow dot">Mengapa ReKain Hadir</span>
    <h2>Satu platform, dua masalah terpecahkan</h2>
    <p class="lede" style="max-width:640px;margin:0 auto;">Limbah tekstil menumpuk di konveksi, sementara UMKM kreatif kekurangan bahan baku. ReKain hadir tepat di titik temu keduanya.</p>
  </div>
</section>

<!-- ===== MASALAH (ringkas) ===== -->
<section class="problem" style="padding-top:0;">
  <div class="wrap">
    <div class="problem-grid">
      <div class="problem-col">
        <h3><i class="bi bi-building me-2"></i>Konveksi</h3>
        <ul>
          <li>Sisa kain menumpuk di gudang tanpa penyaluran</li>
          <li>Berujung dibakar atau ditimbun — mencemari lingkungan</li>
          <li>Tidak ada jejak dampak yang bisa diklaim</li>
        </ul>
      </div>
      <div class="problem-link"><span class="stitch-v"></span></div>
      <div class="problem-col b">
        <h3><i class="bi bi-scissors me-2"></i>UMKM Kreatif</h3>
        <ul>
          <li>Bahan baku kain mahal, biaya produksi membengkak</li>
          <li>Tidak ada akses langsung ke konveksi yang kelebihan stok</li>
          <li>Potensi kreatif terhambat keterbatasan pasokan</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ===== SOLUSI: alur kerja ===== -->
<section class="solusi" style="padding-top:48px;">
  <div class="wrap">
    <span class="eyebrow">Bagaimana ReKain Bekerja</span>
    <h2>Lima langkah dari limbah ke karya</h2>
    <div class="flow">
      @php
        $steps = [
          ['01','Daftar & Verifikasi','Konveksi dan UMKM mendaftar, lalu diverifikasi admin sebelum bisa aktif'],
          ['02','Upload Sisa Kain','Konveksi unggah foto, jenis, warna, dan berat kain ke katalog'],
          ['03','UMKM Menjelajahi','UMKM cari & filter kain sesuai kebutuhan produksinya'],
          ['04','Pengajuan Disetujui','UMKM ajukan jumlah kain, konveksi tinjau dan setujui'],
          ['05','Produk Bernilai Lahir','Kain disalurkan, UMKM mengolahnya menjadi produk bernilai'],
        ];
      @endphp
      @foreach ($steps as $i => $step)
        <div class="flow-step {{ $i === 0 ? 'active' : '' }}">
          <div class="flow-node">{{ $step[0] }}</div>
          <h4>{{ $step[1] }}</h4>
          <p>{{ $step[2] }}</p>
        </div>
        @if (!$loop->last)<div class="flow-connector"></div>@endif
      @endforeach
    </div>
  </div>
</section>

<!-- ===== DAMPAK: angka nyata ===== -->
<section class="impact" style="padding-top:48px;">
  <div class="wrap">
    <span class="eyebrow" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.2);">Dampak Nyata</span>
    <h2>Angka yang tumbuh setiap kain tersalurkan</h2>
    <div class="impact-grid">
      <div class="impact-card">
        <div class="icon"><i class="bi bi-recycle"></i></div>
        <div class="stat-number">{{ number_format($impact['total_kain_kg']) }} Kg</div>
        <div class="label">Kain Tersalurkan</div>
      </div>
      <div class="impact-card">
        <div class="icon"><i class="bi bi-people"></i></div>
        <div class="stat-number">{{ $impact['total_umkm'] }}</div>
        <div class="label">UMKM Terbantu</div>
      </div>
      <div class="impact-card">
        <div class="icon"><i class="bi bi-building"></i></div>
        <div class="stat-number">{{ $impact['total_konveksi'] }}</div>
        <div class="label">Konveksi Aktif</div>
      </div>
      <div class="impact-card">
        <div class="icon"><i class="bi bi-flower1"></i></div>
        <div class="stat-number">{{ $impact['utilisasi_persen'] ?? 0 }}%</div>
        <div class="label">Tingkat Pemanfaatan</div>
      </div>
    </div>
  </div>
</section>

<!-- ===== TOP KONTRIBUTOR ===== -->
<section class="stories" style="padding-top:48px;">
  <div class="wrap">
    <span class="eyebrow">Kontributor Teratas</span>
    <h2>Konveksi dengan kontribusi hijau tertinggi</h2>
    <div class="card card-pad mt-4" style="max-width:640px;">
      @forelse ($topKonveksi as $i => $k)
      <div class="leader-item">
        <div class="leader-rank"><i class="bi {{ $i === 0 ? 'bi-trophy-fill' : ($i === 1 ? 'bi-award-fill' : ($i === 2 ? 'bi-star-fill' : 'bi-circle-fill')) }}"></i></div>
        <div class="flex-grow-1 leader-name">{{ $k->nama_perusahaan }}</div>
        <div class="leader-val">{{ number_format($k->impact_score) }} pts</div>
      </div>
      @empty
      <p class="text-muted small">Belum ada konveksi terdaftar.</p>
      @endforelse
    </div>
    <div class="text-center mt-4">
      <a href="{{ route('register', ['role' => 'konveksi']) }}" class="btn btn-primary">Ikut Berkontribusi</a>
      <a href="{{ route('register', ['role' => 'umkm']) }}" class="btn btn-accent">Cari Bahan Kain</a>
    </div>
  </div>
</section>

@endsection
