@extends('layouts.site')

@section('title', 'Beranda')

@section('content')

<!-- ============ HERO ============ -->
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="eyebrow dot">Platform Ekonomi Sirkular Tekstil</span>
      <h1>Dari Sisa<br>Menjadi Karya</h1>
      <p class="lede">Menghubungkan konveksi dan UMKM untuk menciptakan nilai baru dari sisa kain yang masih layak digunakan — mengurangi limbah, menumbuhkan usaha kreatif.</p>
      <div class="hero-actions">
        <a href="{{ route('register', ['role' => 'konveksi']) }}" class="btn btn-primary">Gabung Sebagai Konveksi</a>
        <a href="{{ route('register', ['role' => 'umkm']) }}" class="btn btn-accent">Gabung Sebagai UMKM</a>
      </div>
      <div class="hero-trust">
        <div><b>{{ number_format($impact['total_kain_kg']) }} Kg</b>Kain tersalurkan</div>
        <div><b>{{ $impact['total_umkm'] }}</b>UMKM terbantu</div>
        <div><b>{{ $impact['total_konveksi'] }}</b>Konveksi aktif</div>
      </div>
    </div>

    <div class="mosaic">
      <div class="swatch swatch-frayed" style="background:var(--terracotta);width:190px;height:190px;top:0;right:30px;transform:rotate(-4deg);"></div>
      <div class="swatch swatch-frayed" style="background:var(--sage);width:150px;height:150px;top:170px;right:200px;transform:rotate(6deg);"></div>
      <div class="swatch swatch-frayed" style="background:var(--forest);width:160px;height:160px;bottom:0;right:40px;transform:rotate(3deg);"></div>
      <div class="swatch" style="background:var(--paper);width:150px;height:108px;top:230px;right:10px;display:flex;align-items:center;justify-content:center;flex-direction:column;transform:rotate(-3deg);">
        <span class="mono" style="font-size:.7rem;color:var(--ink-soft);">Upload Sisa Kain</span>
        <span style="font-size:1.4rem;"><i class="bi bi-scissors"></i></span>
      </div>
    </div>
  </div>
</section>

<!-- ============ MASALAH ============ -->
<section class="problem" id="masalah">
  <div class="wrap">
    <span class="eyebrow">Mengapa ReKain Hadir</span>
    <h2>Dua sisi masalah yang saling melengkapi jawabannya</h2>
    <p class="lede">Limbah tekstil menumpuk di satu sisi, sementara UMKM kreatif kekurangan bahan baku di sisi lain.</p>

    <div class="problem-grid">
      <div class="problem-col">
        <h3><i class="bi bi-building me-2"></i>Limbah Tekstil</h3>
        <ul>
          <li>Kain tersisa dari proses produksi konveksi tidak terpakai secara optimal</li>
          <li>Menumpuk di gudang dan berisiko menjadi limbah jangka panjang</li>
          <li>Tidak termanfaatkan karena minim akses penyaluran ke pihak yang membutuhkan</li>
        </ul>
      </div>
      <div class="problem-link"><span class="stitch-v"></span></div>
      <div class="problem-col b">
        <h3><i class="bi bi-scissors me-2"></i>UMKM Kreatif</h3>
        <ul>
          <li>Sulit mendapatkan bahan baku kain dengan harga terjangkau dan kualitas layak</li>
          <li>Biaya produksi membengkak akibat ketergantungan pada bahan baku baru</li>
          <li>Potensi kreativitas terhambat karena keterbatasan pasokan bahan</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============ SOLUSI ============ -->
<section class="solusi" id="solusi">
  <div class="wrap">
    <span class="eyebrow">Bagaimana ReKain Bekerja</span>
    <h2>Satu alur, dua dampak: lingkungan terjaga, usaha bertumbuh</h2>
    <p class="lede">Alur ini benar-benar berurutan — setiap tahap menjadi prasyarat tahap berikutnya.</p>

    <div class="flow">
      @php
        $steps = [
          ['01','Konveksi','Mendaftar dan mencatat sisa kain produksi'],
          ['02','Upload Sisa Kain','Foto, jenis, warna, dan berat kain diunggah ke katalog'],
          ['03','ReKain','Mencocokkan kain dengan kebutuhan UMKM terdekat'],
          ['04','UMKM','Mengajukan dan menerima kain untuk diolah'],
          ['05','Produk Kreatif','Lahir karya baru bernilai jual dan berkelanjutan'],
        ];
      @endphp
      @foreach ($steps as $i => $step)
        <div class="flow-step {{ $i === 0 ? 'active' : '' }}">
          <div class="flow-node">{{ $step[0] }}</div>
          <h4>{{ $step[1] }}</h4>
          <p>{{ $step[2] }}</p>
        </div>
        @if (!$loop->last)
          <div class="flow-connector"></div>
        @endif
      @endforeach
    </div>
  </div>
</section>

<!-- ============ DAMPAK ============ -->
<section class="impact" id="dampak">
  <div class="wrap">
    <span class="eyebrow" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.2);">Dampak Bersama</span>
    <h2>Angka yang tumbuh setiap kain tersalurkan</h2>
    <p class="lede">Setiap mitra yang bergabung menambah skala dampak lingkungan dan sosial ReKain.</p>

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
        <div class="stat-number">{{ $impact['utilisasi_persen'] }}%</div>
        <div class="label">Tingkat Pemanfaatan Kain</div>
      </div>
    </div>
  </div>
</section>

<!-- ============ CERITA DAMPAK ============ -->
<section class="stories" id="cerita">
  <div class="wrap">
    <span class="eyebrow">Cerita Dampak</span>
    <h2>Sisa kain yang kini punya cerita baru</h2>
    <p class="lede">Kisah nyata dari UMKM yang mengubah sisa kain menjadi karya bernilai.</p>

    <div class="story-row">
      @foreach ($stories as $story)
      <div class="story-card">
        <div class="story-photo" style="background:{{ $story['gradient'] }};">
          @if (!empty($story['foto']))
            <img src="{{ asset('storage/'.$story['foto']) }}" alt="{{ $story['judul'] }}" style="width:100%;height:100%;object-fit:cover;">
          @endif
          <span class="tag">{{ $story['tag'] }}</span>
        </div>
        <div class="story-body">
          <p>{{ $story['cerita'] }}</p>
          <div class="story-meta">
            <span>{{ $story['umkm'] }}</span>
            <span>{{ $story['konveksi'] }}</span>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

@endsection
